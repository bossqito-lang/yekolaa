<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Player Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Video Player Test</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Lesson Information</h5>
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Title:</strong></td>
                                        <td><?= esc($lesson->title) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>File ID:</strong></td>
                                        <td><code><?= $lesson->video_pcloud_file_id ?></code></td>
                                    </tr>
                                    <tr>
                                        <td><strong>MIME Type:</strong></td>
                                        <td><?= $lesson->video_mime_type ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Size:</strong></td>
                                        <td><?= number_format($lesson->video_size) ?> bytes</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Streaming URL:</strong></td>
                                        <td>
                                            <?php if (!empty($streaming_url)): ?>
                                                <span class="text-success">✅ Generated</span>
                                                <br><small><code><?= esc($streaming_url) ?></code></small>
                                            <?php else: ?>
                                                <span class="text-danger">❌ Failed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5>Test Controls</h5>
                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary" onclick="testUrl()">
                                        <i class="fas fa-link"></i> Test URL Accessibility
                                    </button>
                                    <button class="btn btn-info" onclick="copyUrl()">
                                        <i class="fas fa-copy"></i> Copy URL
                                    </button>
                                    <button class="btn btn-success" onclick="openInNewTab()">
                                        <i class="fas fa-external-link-alt"></i> Open in New Tab
                                    </button>
                                </div>
                                <div id="testResult" class="mt-3"></div>
                            </div>
                        </div>

                        <?php if (!empty($streaming_url)): ?>
                            <div class="row">
                                <div class="col-12">
                                    <h5>Video Player</h5>
                                    <div class="ratio ratio-16x9">
                                        <video controls class="w-100 h-100" style="object-fit: cover;">
                                            <source src="<?= esc($streaming_url) ?>" type="video/mp4">
                                            <source src="<?= esc($streaming_url) ?>" type="video/webm">
                                            <source src="<?= esc($streaming_url) ?>" type="video/ogg">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                No streaming URL available. Please check the pCloud configuration and file ID.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function testUrl() {
            const url = '<?= esc($streaming_url) ?>';
            if (!url) {
                showResult('No URL to test', 'warning');
                return;
            }

            showResult('Testing URL...', 'info');
            
            fetch(url, { method: 'HEAD' })
                .then(response => {
                    if (response.ok) {
                        showResult(`✅ URL accessible (Status: ${response.status})`, 'success');
                    } else {
                        showResult(`⚠️ URL returned status: ${response.status}`, 'warning');
                    }
                })
                .catch(error => {
                    showResult(`❌ Error: ${error.message}`, 'danger');
                });
        }

        function copyUrl() {
            const url = '<?= esc($streaming_url) ?>';
            if (!url) {
                showResult('No URL to copy', 'warning');
                return;
            }

            navigator.clipboard.writeText(url).then(() => {
                showResult('✅ URL copied to clipboard', 'success');
            }).catch(() => {
                showResult('❌ Failed to copy URL', 'danger');
            });
        }

        function openInNewTab() {
            const url = '<?= esc($streaming_url) ?>';
            if (!url) {
                showResult('No URL to open', 'warning');
                return;
            }

            window.open(url, '_blank');
            showResult('✅ Opened in new tab', 'success');
        }

        function showResult(message, type) {
            const resultDiv = document.getElementById('testResult');
            resultDiv.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show">${message}</div>`;
        }
    </script>
</body>
</html>
