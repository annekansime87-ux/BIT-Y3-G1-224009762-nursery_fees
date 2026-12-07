<?php use App\Support\View; use App\Support\Csrf; ?>
<p class="eyebrow">Pupil records</p>
<h1>Pupils</h1>
<?php if (!empty($success)): ?><p class="message success"><?= View::escape($success) ?></p><?php endif; ?>
<div class="toolbar">
  <form method="get" action="<?= View::escape(View::basePath() . '/index.php') ?>" class="toolbar-form">
    <input type="hidden" name="route" value="/pupils">
    <input type="search" name="q" placeholder="Search pupils..." value="<?= View::escape($_GET['q'] ?? '') ?>">
    <button class="button">Search</button>
  </form>
  <a class="button" href="<?= View::escape(View::url('/pupils/new')) ?>">+ New pupil</a>
</div>
<section class="report-table-panel">
  <div class="report-table-heading">
    <h2>All pupil records</h2>
    <span><?= count($pupils) ?> record(s)</span>
  </div>
  <?php if ($pupils): ?>
    <div class="report-table-scroll">
      <table class="report-table">
        <thead>
          <tr>
            <th scope="col">Pupil</th>
            <th scope="col">Class</th>
            <th scope="col">Date of birth</th>
            <th scope="col">Parent / guardian</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pupils as $pupil): ?>
            <tr>
              <td><?= View::escape($pupil['full_name']) ?></td>
              <td><?= View::escape($pupil['class_name']) ?></td>
              <td><?= View::escape($pupil['dob']) ?></td>
              <td><?= View::escape($pupil['parent_name']) ?></td>
              <td>
                <div class="table-row-actions">
                  <a class="table-action" href="<?= View::escape(View::url('/pupils/edit?id=' . (int) $pupil['pupil_id'])) ?>">Edit</a>
                  <form class="table-delete-form" method="post" action="<?= View::escape(View::url('/pupils/delete')) ?>" onsubmit="return confirm('Delete this pupil?')">
                    <input type="hidden" name="_csrf" value="<?= View::escape(Csrf::token()) ?>">
                    <input type="hidden" name="pupil_id" value="<?= (int) $pupil['pupil_id'] ?>">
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
    <p class="report-empty">No pupil records found.</p>
  <?php endif; ?>
</section>
