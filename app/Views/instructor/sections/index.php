<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h4 class="page-title"><?= $course->title ?> - Sections</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/instructor/courses">Courses</a></li>
                            <li class="breadcrumb-item active">Sections</li>
                        </ol>
                    </div>
                    <div class="col-sm-6">
                        <div class="float-right d-none d-md-block">
                            <a href="/instructor/courses/<?= $course->id ?>/sections/create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Section
                            </a>
                            <a href="/instructor/courses/<?= $course->id ?>/lessons" class="btn btn-info">
                                <i class="fas fa-play"></i> Manage Lessons
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($sections)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No sections created yet</h5>
                            <p class="text-muted">Create your first section to organize your course content.</p>
                            <a href="/instructor/courses/<?= $course->id ?>/sections/create" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create First Section
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Section Title</th>
                                        <th>Description</th>
                                        <th>Lessons</th>
                                        <th>Status</th>
                                        <th width="200">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="sectionsTable">
                                    <?php foreach ($sections as $index => $section): ?>
                                        <tr data-section-id="<?= $section->id ?>">
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <strong><?= esc($section->title) ?></strong>
                                            </td>
                                            <td>
                                                <?= esc($section->description ?: 'No description') ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-info"><?= $section->lesson_count ?> lessons</span>
                                            </td>
                                            <td>
                                                <?php if ($section->status === 'published'): ?>
                                                    <span class="badge badge-success">Published</span>
                                                <?php elseif ($section->status === 'draft'): ?>
                                                    <span class="badge badge-warning">Draft</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Archived</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="/instructor/courses/<?= $course->id ?>/sections/<?= $section->id ?>/edit" 
                                                       class="btn btn-sm btn-outline-primary" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="/instructor/courses/<?= $course->id ?>/lessons?section=<?= $section->id ?>" 
                                                       class="btn btn-sm btn-outline-info" title="View Lessons">
                                                        <i class="fas fa-play"></i>
                                                    </a>
                                                    <a href="/instructor/courses/<?= $course->id ?>/sections/<?= $section->id ?>/delete" 
                                                       class="btn btn-sm btn-outline-danger" 
                                                       onclick="return confirm('Are you sure you want to delete this section?')"
                                                       title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Drag and drop reordering functionality
$(document).ready(function() {
    if ($('#sectionsTable tr').length > 1) {
        $('#sectionsTable').sortable({
            handle: 'td:first',
            onDrop: function($item, container, _super) {
                _super($item, container);
                
                // Get new order
                var newOrder = [];
                $('#sectionsTable tr').each(function(index) {
                    newOrder.push({
                        section_id: $(this).data('section-id'),
                        order: index + 1
                    });
                });
                
                // Update order in database
                $.ajax({
                    url: '/instructor/courses/<?= $course->id ?>/sections/reorder',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(newOrder),
                    success: function(response) {
                        if (response.success) {
                            // Update row numbers
                            $('#sectionsTable tr').each(function(index) {
                                $(this).find('td:first').text(index + 1);
                            });
                        } else {
                            alert('Failed to reorder sections: ' + response.error);
                        }
                    },
                    error: function() {
                        alert('Failed to reorder sections. Please try again.');
                    }
                });
            }
        });
    }
});
</script>

<?= $this->endSection() ?>
