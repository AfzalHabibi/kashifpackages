<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php title("Permissions"); ?>

<div class="col-sm-12 col-lg-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <div class="header-title">
                <h4 class="card-title"><?= htmlspecialchars($role["name"]) ?> Group Permission</h4>
            </div>
        </div>
        <div class="card-body">
        <?php if (isset($role) && isset($role["id"])): ?>
            <form action="<?= BASE_URL?>/roles/assignPermissions/<?= htmlspecialchars($role["id"]) ?>" method="POST" id="permissionForm">

                <table class="table table-dark">
                    <thead>
                    <tr>
                        <td colspan="5" class="text-center">
                            <b>Give All Permissions</b>
                            <input maxlength="50" type="checkbox" id="allcheck" name="allcheck">
                        </td>
                    </tr>
                        <tr>
                            <th rowspan="2" class="text-center" style="vertical-align: middle;height: 100%;"><b>Module Name</b></th>
                            <th colspan="4" class="text-center"><b>Permissions</b></th>
                        </tr>
                        <tr>
                            <td>All List</td>
                            <td>Create</td>
                            <td>Edit</td>
                            <td>Delete</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                         foreach ($allPermissions['crud'] as $module => $actions):
                            ?>
                            <tr>
                                <td><?= htmlspecialchars(ucfirst($module)) ?></td>
                               
                                <?php foreach (['view', 'create', 'edit', 'delete'] as $action):
                                     ?>
                                    <td>
                                       
                                        <input maxlength="50" type="checkbox" 
                                               name="permissions[]" 
                                               value="<?= htmlspecialchars($module."_".$action) ?>"
                                               class="permission-checkbox"
                                               <?=  in_array(htmlspecialchars($module."_".$action), array_column($assignedPermissions, 'name')) ? 'checked' : '' ?>>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>

                        <!-- Non-CRUD Permissions -->
                        <tr>
                            <td>Others Permissions</td>
                        <td colspan="4" >
                            <?php foreach ($allPermissions['nonCrud'] as $permission => $value): ?>
                                <b style="display:inline-block;width:20%;margin:10px"><?= htmlspecialchars(str_replace('_', ' ', $permission)) ?>
                                        <input maxlength="50" type="checkbox" class="permission-checkbox" name="permissions[]" value="<?= htmlspecialchars($permission) ?>" 
                                            <?= in_array(htmlspecialchars($permission),array_column($assignedPermissions, 'name'))  ? 'checked' : '' ?> >
                                        </b>
                            <?php endforeach; ?>
                        </td>
                        </tr>
                    </tbody>
                </table>
                <button type="submit" class="btn btn-primary mt-3">Save Permissions</button>
            </form>
            <?php else: ?>
                <p>No role selected or role data missing.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<script>
    // When the "Give All Permissions" checkbox is clicked
    document.getElementById("allcheck").addEventListener("change", function() {
        // Get all permission checkboxes
        let checkboxes = document.querySelectorAll(".permission-checkbox");
        // Check or uncheck all based on the "Give All Permissions" checkbox state
        checkboxes.forEach(function(checkbox) {
            checkbox.checked = document.getElementById("allcheck").checked;
        });
    });

    // Watch for individual checkbox changes and update the "Give All Permissions" checkbox
    let permissionCheckboxes = document.querySelectorAll(".permission-checkbox");
    permissionCheckboxes.forEach(function(checkbox) {
        checkbox.addEventListener("change", function() {
            let allChecked = true;
            permissionCheckboxes.forEach(function(checkbox) {
                if (!checkbox.checked) {
                    allChecked = false;
                }
            });
            // If all permission checkboxes are checked, check the "Give All Permissions" checkbox
            document.getElementById("allcheck").checked = allChecked;
        });
    });

    // Confirm before submitting the form
    document.getElementById("permissionForm").addEventListener("submit", function(event) {
        const confirmation = confirm("Are you sure you want to give these permissions?");
        if (!confirmation) {
            event.preventDefault(); // Prevent form submission if the user cancels
        }
    });
</script>
