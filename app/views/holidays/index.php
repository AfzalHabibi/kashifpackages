<?php
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../models/User.php';
$user = new User();
?>
<?php title("Holidays"); ?>
<style>
    @media print {
        body * {
            visibility: hidden !important;
        }

        .table-responsive,
        .table-responsive table,
        .table-responsive thead,
        .table-responsive tbody,
        .table-responsive tr,
        .table-responsive td,
        .table-responsive th {
            visibility: visible !important;
        }

        .showOnPrint {
            visibility: visible !important;
        }

        .table-responsive {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        .list-action,
        .add-list,
        .btn,
        .pagination,
        .dataTables_filter,
        #print-ladger,
        .dataTables_length,
        .dataTables_info,
        .dataTables_paginate,
        .hideOnPrint {
            display: none !important;
        }
    }
</style>
<!-- main -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="row p-3">
                    <div class="col-6">
                        <h5 class="text-left">Holidays List</h5>
                    </div>
                    <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
                        <div class="d-flex" style="gap: 5px;">
                            <button data-toggle="modal" data-target="#addHolidayModal" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Add Holiday</button>
                            <?php if (!empty($holidays)) { ?>
                                <button id="print-ladger" class="btn btn-secondary btn-sm"><i class="ri-printer-line"></i>Print</button>
                            <?php } ?>
                        </div>
                    </div>
                    <!-- Page end  -->
                </div>
                <hr class="m-3">
                <div class="card-body">
                    <div class="table-responsive rounded mb-3">
                        <?php if (!empty($holidays)): ?>
                            <table class="table table-striped table-sm table-hover">
                                <thead class="bg-white text-uppercase">
                                    <tr class="ligth ligth-data">
                                        <th>Sr#</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Created By</th>
                                        <th class="hideOnPrint">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="ligth-body">
                                    <?php
                                    $sr = ($currentPage - 1) * PAGINATION_LIMIT;
                                    foreach ($holidays as $holiday):
                                        $sr += 1;
                                        $created_by = $user->getById($holiday["created_by"])["user_name"];
                                    ?>
                                        <tr>
                                            <td><?= $sr ?></td>
                                            <td><?= date('d-m-Y', strtotime($holiday["start_date"])) ?></td>
                                            <td><?= date('d-m-Y', strtotime($holiday["end_date"])) ?></td>
                                            <td><?= $holiday["title"] ?></td>
                                            <td><?= $holiday["description"] ?></td>
                                            <td><?= $created_by ?></td>
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    <button class="badge bg-success mr-2" data-toggle="modal" data-target="#editHolidayModal" data-id="<?= $holiday['id'] ?>" data-start_date="<?= date("Y-m-d",strtotime($holiday['start_date'])) ?>" data-end_date="<?= date("Y-m-d",strtotime($holiday['end_date'])) ?>" data-title="<?= $holiday['title'] ?>" data-description="<?= $holiday['description'] ?>"><i class="ri-pencil-line mr-0"></i></button>
                                                    <a class="badge bg-warning mr-2" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"
                                                        href="<?= BASE_URL ?>/holidays/delete/<?= $holiday['id'] ?>"
                                                        onclick="return confirm('Are you sure you want to delete this holiday?')"><i class="ri-delete-bin-line mr-0"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php if ($totalPages > 1): ?>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination" style=" justify-self: end;">
                                        <?php if ($currentPage > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage - 1 ?>" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <li class="page-item <?= $currentPage == 1 ? 'active' : '' ?>"><a class="page-link" href="?page=1">1</a></li>
                                        <?php if ($currentPage > 3): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>

                                        <?php for ($i = max(2, $currentPage - 1); $i <= min($totalPages - 1, $currentPage + 1); $i++): ?>
                                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                            </li>
                                        <?php endfor; ?>
                                        <?php if ($currentPage < $totalPages - 2): ?>
                                            <li class="page-item"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                        <li class="page-item <?= $currentPage == $totalPages ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $totalPages ?>"><?= $totalPages ?></a></li>

                                        <?php if ($currentPage < $totalPages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?= $currentPage + 1 ?>" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        <?php else: ?>
                            <h5 class="text-center">No Holidays found.</h5>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Add Holiday Modal -->
<div class="modal fade" id="addHolidayModal" tabindex="-1" role="dialog" aria-labelledby="addHolidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addHolidayModalLabel">Add Holiday</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addHolidayForm" action="<?= BASE_URL ?>/holidays/store" method="post" data-toggle="validator">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Start Date *</label>
                            <input type="date" name="start_date" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>End Date *</label>
                            <input type="date" name="end_date" class="form-control-sm form-control currentDate" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Title *</label>
                            <input type="text" name="title" class="form-control-sm form-control" required maxlength="255">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Description</label>
                            <textarea name="description" class="form-control-sm form-control" maxlength="255"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Add Holiday</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Holiday Modal -->
<div class="modal fade" id="editHolidayModal" tabindex="-1" role="dialog" aria-labelledby="editHolidayModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editHolidayModalLabel">Edit Holiday</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editHolidayForm" method="post" data-toggle="validator">
                    <input type="hidden" name="id" id="editHolidayId">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Start Date *</label>
                            <input type="date" name="start_date" id="editHolidayStartDate" class="form-control-sm form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>End Date *</label>
                            <input type="date" name="end_date" id="editHolidayEndDate" class="form-control-sm form-control" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Title *</label>
                            <input type="text" name="title" id="editHolidayTitle" class="form-control-sm form-control" required maxlength="255">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Description</label>
                            <textarea name="description" id="editHolidayDescription" class="form-control-sm form-control" maxlength="255"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-sm">Update Holiday</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const printBtn = document.getElementById("print-ladger");
        if (printBtn != null) {
            printBtn.addEventListener("click", function() {
                const now = new Date();
                const formattedDateTime = now.toLocaleString();
                window.print();
            });
        }

        $('#editHolidayModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const start_date = button.data('start_date');
            const end_date = button.data('end_date');
            const title = button.data('title');
            const description = button.data('description');
            const modal = $(this);
            modal.find('#editHolidayId').val(id);
            modal.find('#editHolidayStartDate').val(start_date);
            modal.find('#editHolidayEndDate').val(end_date);
            modal.find('#editHolidayTitle').val(title);
            modal.find('#editHolidayDescription').val(description);

            // Update the form action dynamically
            modal.find('#editHolidayForm').attr('action', '<?= BASE_URL ?>/holidays/update/' + id);
        });
    });
</script>

<!-- footer -->
<?php require_once __DIR__ . '/../layouts/footer.php' ?>