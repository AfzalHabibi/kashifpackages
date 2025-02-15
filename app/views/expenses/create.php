<div class="card">
    <div class="row p-3">
        <div class="col-6">
            <h5 class="text-left">Add Expense</h5>
        </div>
        <div class="col-6 d-flex flex-wrap g-3" style="justify-content: flex-end;">
            <div class="d-flex" style="gap: 5px;">
                <a href="<?= BASE_URL ?>/expenses/view" class="btn btn-primary btn-sm"><i class="ri-file-list-line mr-3"></i>Expenses List</a>
            </div>
        </div>
        <!-- Page end  -->
    </div>
    <hr class="m-3">
    <div class="card-body">
        <form action="<?= BASE_URL ?>/expenses/store" method="POST" data-toggle="validator">
            <button type="submit" class="btn btn-primary btn-sm sm-full-width">Add Expense</button>
        </form>
    </div>
</div>
