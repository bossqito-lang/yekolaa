<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Create Contract' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus text-primary"></i> Create Contract
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance/contract-management') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Contract Management
            </a>
        </div>
    </div>

    <!-- Create Contract Form -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">New Contract</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('admin/legal-compliance/contract-management/create') ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Contract Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" required 
                                           placeholder="e.g., Instructor Agreement - John Doe">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type">Contract Type <span class="text-danger">*</span></label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="">Select Contract Type</option>
                                        <option value="instructor_agreement">Instructor Agreement</option>
                                        <option value="partnership_agreement">Partnership Agreement</option>
                                        <option value="service_agreement">Service Agreement</option>
                                        <option value="employment_contract">Employment Contract</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="start_date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="end_date">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="parties">Parties Involved</label>
                            <textarea class="form-control" id="parties" name="parties" rows="3" 
                                      placeholder="List the parties involved in this contract..."></textarea>
                        </div>

                        <div class="form-group">
                            <label for="content">Contract Content <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="20" required 
                                      placeholder="Enter the contract content here..."></textarea>
                            <small class="form-text text-muted">
                                Include all terms, conditions, and clauses of the contract.
                            </small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Contract
                            </button>
                            <a href="<?= base_url('admin/legal-compliance/contract-management') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Sample Contract Templates -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sample Contract Templates</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Instructor Agreement</h6>
                                    <p class="card-text">Standard agreement for course instructors.</p>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadInstructorTemplate()">
                                        <i class="fas fa-copy"></i> Use Template
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Partnership Agreement</h6>
                                    <p class="card-text">Agreement for business partnerships.</p>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadPartnershipTemplate()">
                                        <i class="fas fa-copy"></i> Use Template
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Service Agreement</h6>
                                    <p class="card-text">Standard service provider agreement.</p>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="loadServiceTemplate()">
                                        <i class="fas fa-copy"></i> Use Template
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function loadInstructorTemplate() {
    const template = `INSTRUCTOR AGREEMENT

This Instructor Agreement (the "Agreement") is entered into on ${new Date().toLocaleDateString()} between:

[PLATFORM NAME] (the "Platform") and [INSTRUCTOR NAME] (the "Instructor").

1. SERVICES
The Instructor agrees to create and deliver educational content for the Platform.

2. COMPENSATION
The Instructor will receive [PERCENTAGE]% of the revenue generated from their courses.

3. INTELLECTUAL PROPERTY
The Instructor retains ownership of their content while granting the Platform a license to distribute it.

4. TERM
This agreement begins on [START DATE] and continues until terminated by either party.

5. TERMINATION
Either party may terminate this agreement with 30 days written notice.`;

    document.getElementById('content').value = template;
    document.getElementById('title').value = 'Instructor Agreement';
    document.getElementById('type').value = 'instructor_agreement';
    document.getElementById('start_date').value = new Date().toISOString().split('T')[0];
}

function loadPartnershipTemplate() {
    const template = `PARTNERSHIP AGREEMENT

This Partnership Agreement (the "Agreement") is entered into on ${new Date().toLocaleDateString()} between:

[PARTY 1 NAME] and [PARTY 2 NAME] (collectively, the "Partners").

1. PURPOSE
The Partners agree to collaborate on [PROJECT DESCRIPTION].

2. CONTRIBUTIONS
Each Partner will contribute resources, expertise, and time as outlined in this agreement.

3. PROFIT SHARING
Profits and losses will be shared equally between the Partners.

4. DECISION MAKING
Major decisions require unanimous consent of all Partners.

5. TERM
This partnership begins on [START DATE] and continues until terminated.`;

    document.getElementById('content').value = template;
    document.getElementById('title').value = 'Partnership Agreement';
    document.getElementById('type').value = 'partnership_agreement';
    document.getElementById('start_date').value = new Date().toISOString().split('T')[0];
}

function loadServiceTemplate() {
    const template = `SERVICE AGREEMENT

This Service Agreement (the "Agreement") is entered into on ${new Date().toLocaleDateString()} between:

[CLIENT NAME] (the "Client") and [SERVICE PROVIDER NAME] (the "Provider").

1. SERVICES
The Provider agrees to deliver the following services: [SERVICE DESCRIPTION]

2. PAYMENT
The Client agrees to pay [AMOUNT] for the services provided.

3. TIMELINE
Services will be completed by [DEADLINE DATE].

4. DELIVERABLES
The Provider will deliver [LIST OF DELIVERABLES].

5. TERMS
This agreement is effective from [START DATE] until [END DATE].`;

    document.getElementById('content').value = template;
    document.getElementById('title').value = 'Service Agreement';
    document.getElementById('type').value = 'service_agreement';
    document.getElementById('start_date').value = new Date().toISOString().split('T')[0];
}

$(document).ready(function() {
    // Add any additional JavaScript functionality here
});
</script>
<?= $this->endSection() ?>
