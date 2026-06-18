<?php $this->load->view('admin/include/head'); ?>

<div class="page-title-area">
    <h4 class="page-title">Update Fixed About</h4>
</div>

<div class="main-content-inner">
    <div class="row">
        <div class="col-12 mt-5">

            <?php if($this->session->flashdata('success_msg')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success_msg'); ?></div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error_msg')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error_msg'); ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">

                    <?php echo form_open_multipart(admin_url() . 'about/do_edit_about'); ?>

                    <input type="hidden" name="id" value="<?= $about->id ?>">

                    <div class="form-group">
                        <label>Home About Short Description</label>
                        <textarea class="form-control" name="short_description" rows="4"><?= $about->short_description ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Home About Image</label>
                        <input type="file" name="about_image" class="form-control">

                        <?php if(!empty($about->about_image)) { ?>
                            <img src="<?= base_url('uploads/about/'.$about->about_image); ?>" width="150" class="mt-2">
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>About Banner Title</label>
                        <input class="form-control" type="text"
                            name="about_banner_title"
                            value="<?= $about->about_banner_title ?>">
                    </div>

                    <div class="form-group">
                        <label>About Banner Text</label>
                        <input class="form-control" type="text"
                            name="about_banner_text"
                            value="<?= $about->about_banner_text ?>">
                    </div>
                    <div class="form-group">
                        <label>About Banner Image</label>
                        <input type="file" name="about_banner_image" class="form-control">

                        <?php if(!empty($about->about_banner_image)) { ?>
                            <img src="<?= base_url('uploads/about/'.$about->about_banner_image); ?>" width="150" class="mt-2">
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>About Details</label>
                        <textarea class="form-control" name="about_details" rows="4"><?= $about->about_details ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>About Details Image</label>
                        <input type="file" name="about_details_image" class="form-control">

                        <?php if(!empty($about->about_details_image)) { ?>
                            <img src="<?= base_url('uploads/about/'.$about->about_details_image); ?>" width="150" class="mt-2">
                        <?php } ?>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Update</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('about_details', {
        height: 300
    });
</script> -->

<?php $this->load->view('admin/include/footer'); ?>
