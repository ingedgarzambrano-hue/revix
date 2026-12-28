<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="content-header">
    <div class="container-fluid">
        <h4 class="m-0"><?= $page_title ?></h4>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <?php if (session()->get('user_idproyecto') == "1"): ?>
            <iframe title="pbiventaswom" style="width:100%; height:90vh;" src="https://app.powerbi.com/view?r=eyJrIjoiMTE1YWMzYjAtNmVhZC00MzU1LWJhNjItMTZjZGIzNjNiNzYyIiwidCI6ImIwY2Y5ODQ2LWUxNzItNDU5Yy04MGMxLTFlY2IxNjExMjNhZSJ9" frameborder="0" allowFullScreen="true"></iframe>
        <?php endif; ?>
        <?php if (session()->get('user_idproyecto') == "3"): ?>
            <iframe title="pbiventasclaro" style="width:100%; height:90vh;" src="" frameborder="0" allowFullScreen="true"></iframe>
        <?php endif; ?>
    </div>
</div>

<!-- fin de modal -->

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->endSection() ?>