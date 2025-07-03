<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php title("Permissions"); ?>

<div class="col-sm-12 col-lg-12">
    <div class="card p-3">
        <div class="row">
            <div class="col-6">
                <h5 class="text-left"><?= htmlspecialchars($role["name"]) ?> Group Permission</h5>
            </div>
        </div>
        <hr class="m-1">
        <div class="card-body">
            <?php if (isset($role) && isset($role["id"])): ?>
                <form action="<?= BASE_URL ?>/roles/assignPermissions/<?= htmlspecialchars($role["id"]) ?>" method="POST" id="permissionForm">
                    <label>
                        <span id="toggleAll" style="cursor: pointer; font-size: 18px;">➕</span>
                        <input type="checkbox" id="allcheck">
                        <b>Give All Permissions</b>
                    </label>

                    <ul class="permission-tree">
                        <?php
                        $groupedModules = ['hr' => [], 'finance' => [], 'parties' => [], 'other' => []];
                        foreach ($allPermissions['crud'] as $module => $actions) {
                            if (preg_match('/^(hr|finance|parties)_(.+)$/', $module, $matches)) {
                                $groupedModules[$matches[1]][$matches[2]] = $actions;
                            } else {
                                $groupedModules['other'][$module] = $actions;
                            }
                        }
                        ?>

                        <?php foreach ($groupedModules as $group => $modules): ?>
                            <?php if (!empty($modules) && $group !== 'other'): ?>
                                <li>
                                    <span class="toggle-icon" style="cursor: pointer;">➕</span>
                                    <input type="checkbox" class="module-checkbox">
                                    <b><?= htmlspecialchars(ucfirst($group)) ?></b>
                                    <ul>
                                        <?php foreach ($modules as $module => $actions): ?>
                                            <li>
                                                <span class="toggle-icon" style="cursor: pointer;">➕</span>
                                                <input type="checkbox" class="module-checkbox">
                                                <b><?= htmlspecialchars(ucfirst($module)) ?></b>
                                                <ul>
                                                    <?php foreach ($actions as $action): ?>
                                                        <li>
                                                            <label>
                                                                <input type="checkbox"
                                                                    name="permissions[]"
                                                                    value="<?= htmlspecialchars($group . "_" . $module . "_" . $action) ?>"
                                                                    class="permission-checkbox"
                                                                    <?= in_array(htmlspecialchars($group . "_" . $module . "_" . $action), array_column($assignedPermissions, 'name')) ? 'checked' : '' ?>>
                                                                <?= ucfirst($action) ?>
                                                            </label>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <!-- Other CRUD Permissions -->
                        <?php foreach ($groupedModules['other'] as $module => $actions): ?>
                            <li>
                                <span class="toggle-icon" style="cursor: pointer;">➕</span>
                                <input type="checkbox" class="module-checkbox">
                                <b><?= htmlspecialchars(ucfirst($module)) ?></b>
                                <ul>
                                    <?php foreach ($actions as $action): ?>
                                        <li>
                                            <label>
                                                <input type="checkbox"
                                                    name="permissions[]"
                                                    value="<?= htmlspecialchars($module . "_" . $action) ?>"
                                                    class="permission-checkbox"
                                                    <?= in_array(htmlspecialchars($module . "_" . $action), array_column($assignedPermissions, 'name')) ? 'checked' : '' ?>>
                                                <?= ucfirst($action) ?>
                                            </label>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endforeach; ?>

                        <!-- Non-CRUD Permissions -->
                        <li>
                            <span class="toggle-icon" style="cursor: pointer;">➕</span>
                            <input type="checkbox" class="module-checkbox">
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
                    <div class="form-actions"> 
                        <button type="submit" class="btn btn-primary btn-sm mt-3 sm-full-width" <?= ($role["id"] == 1) ? 'disabled title="Cannot modify admin permissions"' : '' ?>>Save Permissions</button>
                    </div>
                </form>
            <?php else: ?>
                <p class="empty-message">No role selected or role data missing.</p>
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
        position: relative;
    }

    .permission-tree ul {
        margin-left: 20px;
        display: none;
    }

    .toggle-icon {
        margin-right: 5px;
    }
</style>

<script>
    function updateModuleCheckbox(moduleCheckbox) {
        let subPermissions = moduleCheckbox.parentElement.querySelectorAll("ul input.permission-checkbox");
        let allChecked = Array.from(subPermissions).every(checkbox => checkbox.checked);
        let noneChecked = Array.from(subPermissions).every(checkbox => !checkbox.checked);

        moduleCheckbox.checked = allChecked ? true : false;
    }

    function updateAllCheck() {
        let allModules = document.querySelectorAll(".module-checkbox");
        let allChecked = Array.from(allModules).every(module => module.checked);
        let noneChecked = Array.from(allModules).every(module => !module.checked);

        document.getElementById("allcheck").checked = allChecked ? true : false;
        document.getElementById("toggleAll").textContent = allChecked ? "➖" : "➕";
    }

    document.getElementById("toggleAll").addEventListener("click", function() {
        let checkboxes = document.querySelectorAll(".permission-checkbox, .module-checkbox");
        let permissionLists = document.querySelectorAll(".permission-tree ul");

        let allChecked = document.getElementById("allcheck").checked;
        checkboxes.forEach(checkbox => checkbox.checked = !allChecked);
        permissionLists.forEach(ul => ul.style.display = !allChecked ? "block" : "none");

        document.getElementById("allcheck").checked = !allChecked;
        this.textContent = allChecked ? "➕" : "➖";
    });

    document.getElementById("allcheck").addEventListener("change", function() {
        let checkboxes = document.querySelectorAll(".permission-checkbox, .module-checkbox");
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);

        let permissionLists = document.querySelectorAll(".permission-tree ul");
        permissionLists.forEach(ul => ul.style.display = this.checked ? "block" : "none");

        document.getElementById("toggleAll").textContent = this.checked ? "➖" : "➕";
    });

    document.querySelectorAll(".toggle-icon").forEach(icon => {
        icon.addEventListener("click", function() {
            let subList = this.parentElement.querySelector("ul");
            if (subList) {
                let isVisible = subList.style.display === "block";
                subList.style.display = isVisible ? "none" : "block";
                this.textContent = isVisible ? "➕" : "➖";
            }
        });
    });

    document.querySelectorAll(".module-checkbox").forEach(moduleCheckbox => {
        moduleCheckbox.addEventListener("change", function() {
            let subPermissions = this.parentElement.querySelectorAll("ul input.permission-checkbox");
            subPermissions.forEach(sub => sub.checked = this.checked);
            updateAllCheck();
        });
    });

    document.querySelectorAll(".permission-checkbox").forEach(permissionCheckbox => {
        permissionCheckbox.addEventListener("change", function() {
            let moduleCheckbox = this.closest("li").querySelector(".module-checkbox");
            updateModuleCheckbox(moduleCheckbox);
            updateAllCheck();
        });
    });

    document.getElementById("permissionForm").addEventListener("submit", function(event) {
        if (!confirm("Are you sure you want to give these permissions?")) {
            event.preventDefault();
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".module-checkbox").forEach(moduleCheckbox => {
            updateModuleCheckbox(moduleCheckbox);
        });
        updateAllCheck();
    });
</script>