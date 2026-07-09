<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?> - Caffe Ordering</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?= $this->renderSection('auth_styles') ?>
</head>

<body class="min-h-screen flex">
    <div class=" md:flex w-1/2  items-center justify-center  bg-center bg-cover hidden"
        style="background-image: url('<?= base_url('img.jpg') ?>');">
    </div>
    <div class="w-full md:w-1/2 flex items-center justify-center p-8">
        <div class="w-full max-w-sm">
            <?= $this->renderSection('content') ?>
        </div>
    </div>
</body>

</html>