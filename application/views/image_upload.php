<!DOCTYPE html>
<html>
<head>
    <title>Multiple Image → WebP Converter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Upload Multiple Images & Convert to WebP</h5>
        </div>

        <div class="card-body">

            <?= form_open_multipart('image/upload_multiple'); ?>

                <div class="mb-3">
                    <label class="form-label">Select Images</label>
                    <input type="file" name="images[]" class="form-control" multiple required>
                </div>

                <button class="btn btn-success">Upload & Convert</button>

            <?= form_close(); ?>

            <?php if (!empty($results)) { ?>
                <hr>
                <div class="row">
                    <?php foreach ($results as $res) { ?>

                        <?php if (!empty($res['error'])) { ?>
                            <div class="col-12">
                                <div class="alert alert-danger">
                                    <?= $res['error']; ?>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <img src="<?= $res['webp']; ?>" class="card-img-top">
                                    <div class="card-body text-center">
                                        <a href="<?= $res['webp']; ?>" download class="btn btn-sm btn-primary">
                                            Download WebP
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                    <?php } ?>
                </div>
            <?php } ?>

        </div>
    </div>
</div>

</body>
</html>
