<?= view('admin/partials/header', ['title' => 'Products']) ?>
<?= view('admin/partials/sidebar', ['currentPage' => 'products']) ?>

<div class="page-title">Categories and Subcategories</div>

<div class="grid-2">
    <div class="card">
        <div class="section-title">Create Category</div>
        <form method="post" action="<?= base_url('admin/products/category/save') ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label">Category Name</label>
                <input type="text" name="category_name" class="form-control" placeholder="Enter category name">
            </div>
            <button type="submit" class="btn btn-green">Save Category</button>
        </form>
    </div>

    <div class="card">
        <div class="section-title">Create Subcategory</div>
        <form method="post" action="<?= base_url('admin/products/subcategory/save') ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label">Select Category</label>
                <select name="category_id" class="form-control">
                    <option value="">Choose category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= esc($category['id']) ?>"><?= esc($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Subcategory Name</label>
                <input type="text" name="subcategory_name" class="form-control" placeholder="Enter subcategory name">
            </div>
            <button type="submit" class="btn btn-blue">Save Subcategory</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="section-title">Subcategory List</div>
    <div class="table-wrap">
        <?php if (!empty($subcategories)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Subcategory</th>
                        <th>Slug</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subcategories as $subcategory): ?>
                        <tr>
                            <td><?= esc($subcategory['category_name'] ?? '-') ?></td>
                            <td><?= esc($subcategory['name'] ?? '-') ?></td>
                            <td><?= esc($subcategory['slug'] ?? '-') ?></td>
                            <td>
                                <a href="<?= base_url('admin/products/subcategory/delete/' . $subcategory['id']) ?>"
                                   class="btn btn-red"
                                   onclick="return confirm('Delete this subcategory?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="muted">No subcategories found.</p>
        <?php endif; ?>
    </div>
</div>

<?= view('admin/partials/footer') ?>