<?php if ($this->session->flashdata('success')) { ?>
    <div class="alert alert-success" style="width: 50%;text-align: center;margin: auto;">
        <strong>Éxito!</strong> <?php echo $this->session->flashdata('success'); ?>
    </div>

<?php } else if ($this->session->flashdata('error')) {  ?>
    <div class="alert alert-danger"style="width: 50%;text-align: center;margin: auto;">
        <?php
        if (is_array($this->session->flashdata('error'))) { ?>
            <ul class="m-0">
                <?php foreach ($this->session->flashdata('error') as $error) { ?>
                    <li><span><?php echo e($error) ?></span></li>
                <?php } ?>
            </ul>
        <?php } else { ?>
            <strong>Error!</strong> <?php echo $this->session->flashdata('error'); ?>
        <?php } ?>
    </div>

<?php } else if ($this->session->flashdata('warning')) {  ?>

    <div class="alert alert-warning">
        <strong>Precaución!</strong> <?php echo $this->session->flashdata('warning'); ?>
    </div>

<?php } else if ($this->session->flashdata('info')) {  ?>

    <div class="alert alert-info">
        <strong>Info!</strong> <?php echo $this->session->flashdata('info'); ?>
    </div>
<?php } ?>