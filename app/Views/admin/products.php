<?= view('admin/partials/header', ['title' => 'Products']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'products']) ?>

<div class="page-card">
    <div class="page-title">Create or Update Subcategory</div>

    <div class="grid-2">
        <div>
            <div class="form-group">
                <label class="form-label">Subcategory</label>
                <input type="text" class="form-control" placeholder="Classification Name">
            </div>

            <div class="form-group">
                <label class="form-label">Parent Category</label>
                <input type="text" class="form-control" placeholder="Parent Category">
            </div>

            <div class="form-group">
                <label class="form-label">Allowed Content Type</label>
                <input type="text" class="form-control" placeholder="Allowed Content Type">
            </div>

            <button type="button" class="btn btn-green">Save</button>
        </div>

        <div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <input type="text" class="form-control" placeholder="Name of category">
            </div>

            <button type="button" class="btn btn-blue">Save</button>
        </div>
    </div>
</div>

<div class="page-card">
    <div class="section-title">Category Table</div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Category Name</th>
                <th>Subcategory</th>
                <th>Last Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Presentation Slides</td>
                <td>Academic</td>
                <td>Updated</td>
            </tr>
        </tbody>
    </table>
</div>

<?= view('admin/partials/footer') ?>