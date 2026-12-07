<?php use App\Support\View; use App\Support\Csrf; ?>
<p class="eyebrow">Parent records</p>
<h1>Parents</h1>
<?php if (!empty($success)): ?><p class="message success"><?= View::escape($success) ?></p><?php endif; ?>
<div class="toolbar">
  <form method="get" action="<?= View::escape(View::basePath() . '/index.php') ?>" class="toolbar-form">
    <input type="hidden" name="route" value="/parents">
    <input type="search" name="q" placeholder="Search parents..." value="<?= View::escape($_GET['q'] ?? '') ?>">
    <button class="button">Search</button>
  </form>
  <a class="button" href="<?= View::escape(View::url('/parents/new')) ?>">+ New parent</a>
</div>
<section class="report-table-panel">
  <div class="report-table-heading">
    <h2>All parent records</h2>
    <span><?= count($parents) ?> record(s)</span>
  </div>
  <?php if ($parents): ?>
    <div class="report-table-scroll">
      <table class="report-table">
        <thead>
          <tr>
            <th scope="col">Parent / guardian</th>
            <th scope="col">Phone</th>
            <th scope="col">Email</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($parents as $parent): ?>
            <tr>
              <td><?= View::escape($parent['full_name']) ?></td>
              <td><?= View::escape($parent['phone']) ?></td>
              <td><?= View::escape($parent['email']) ?></td>
              <td>
                <div class="table-row-actions">
                  <a class="table-action" href="<?= View::escape(View::url('/parents/edit?id=' . (int) $parent['parent_id'])) ?>">Edit</a>
                  <form class="table-delete-form" method="post" action="<?= View::escape(View::url('/parents/delete')) ?>" onsubmit="return confirm('Delete this parent?')">
                    <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
                    <input type="hidden" name="parent_id" value="<?= (int) $parent['parent_id'] ?>">
                    <button class="button-danger">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="report-empty">No parent records found.</p>
  <?php endif; ?>
</section>
