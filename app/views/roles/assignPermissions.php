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
                    <div class="mb-3">
                        <label>
                            <input type="checkbox" id="allcheck">
                            <b>Give All Permissions</b>
                        </label>
                    </div>
                    
                    <ul class="permission-tree">
                        <?php foreach ($allPermissions['crud'] as $module => $actions): ?>
                            <li>
                                <input type="checkbox" class="module-checkbox">
                                <b><?= htmlspecialchars(ucfirst($module)) ?></b>
                                <ul>
                                    <?php foreach (['view', 'create', 'edit', 'delete'] as $action): ?>
                                        <li>
                                            <label>
                                                <input type="checkbox" 
                                                       name="permissions[]" 
                                                       value="<?= htmlspecialchars($module."_".$action) ?>"
                                                       class="permission-checkbox"
                                                       <?= in_array(htmlspecialchars($module."_".$action), array_column($assignedPermissions, 'name')) ? 'checked' : '' ?>>
                                                <?= ucfirst($action) ?>
                                            </label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endforeach; ?>

                        <!-- Non-CRUD Permissions -->
                        <li>
                            <b>Other Permissions</b>
                            <ul>
                                <?php foreach ($allPermissions['nonCrud'] as $permission => $value): ?>
                                    <li>
                                        <label>
                                            <input type="checkbox" class="permission-checkbox" name="permissions[]" value="<?= htmlspecialchars($permission) ?>" 
                                                <?= in_array(htmlspecialchars($permission), array_column($assignedPermissions, 'name')) ? 'checked' : '' ?>>
                                            <?= htmlspecialchars(str_replace('_', ' ', $permission)) ?>
                                        </label>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    </ul>

                    <button type="submit" class="btn btn-primary mt-3">Save Permissions</button>
                </form>
            <?php else: ?>
                <p>No role selected or role data missing.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

<style>
    .permission-tree {
        list-style-type: none;
        padding-left: 20px;
    }
    .permission-tree li {
        margin: 5px 0;
    }
    .permission-tree ul {
        margin-left: 20px;
        display: none;
    }
</style>

<script>
    document.getElementById("allcheck").addEventListener("change", function() {
        let checkboxes = document.querySelectorAll(".permission-checkbox");
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
        document.querySelectorAll(".permission-tree ul").forEach(ul => ul.style.display = this.checked ? "block" : "none");
    });

    document.querySelectorAll(".module-checkbox").forEach(moduleCheckbox => {
        moduleCheckbox.addEventListener("change", function() {
            let subPermissions = this.parentElement.querySelectorAll("ul input");
            subPermissions.forEach(sub => sub.checked = this.checked);
        });

        moduleCheckbox.addEventListener("click", function() {
            let subList = this.parentElement.querySelector("ul");
            if (subList) subList.style.display = subList.style.display === "block" ? "none" : "block";
        });
    });

    document.getElementById("permissionForm").addEventListener("submit", function(event) {
        if (!confirm("Are you sure you want to give these permissions?")) {
            event.preventDefault();
        }
    });
</script>
