<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h4 class="page-title">Create Section</h4>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/instructor/courses">Courses</a></li>
                            <li class="breadcrumb-item"><a href="/instructor/courses/<?= $course->id ?>/sections">Sections</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Add New Section to "<?= esc($course->title) ?>"</h5>
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <form action="/instructor/courses/<?= $course->id ?>/sections/create" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="form-group">
                            <label for="title">Section Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= old('title') ?>" required 
                                   placeholder="e.g., Introduction to Web Development">
                            <small class="form-text text-muted">Give your section a clear, descriptive title.</small>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" 
                                      placeholder="Describe what students will learn in this section..."><?= old('description') ?></textarea>
                            <small class="form-text text-muted">Optional: Provide a brief overview of this section's content.</small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="publish" name="publish" value="1" checked>
                                <label class="custom-control-label" for="publish">
                                    Publish section immediately
                                </label>
                            </div>
                            <small class="form-text text-muted">Uncheck to save as draft and publish later.</small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Section
                            </button>
                            <a href="/instructor/courses/<?= $course->id ?>/sections" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Auto-save draft functionality
    let autoSaveTimer;
    const form = $('form');
    
    form.on('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(function() {
            // Auto-save logic could be implemented here
            console.log('Auto-saving draft...');
        }, 2000);
    });
    
    // Form validation
    form.on('submit', function(e) {
        const title = $('#title').val().trim();
        if (!title) {
            e.preventDefault();
            alert('Please enter a section title.');
            $('#title').focus();
            return false;
        }
    });
});
</script>

<?= $this->endSection() ?>
