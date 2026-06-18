<?php $this->load->view('admin/include/head'); ?>

<style>
input[type="file"] {
   display: block;
}
.imageThumb {
   max-height: 75px;
   border: 2px solid;
   padding: 1px;
   cursor: pointer;
}
.img-delete {
   display: block;
   background: #444;
   border: 1px solid black;
   color: white;
   text-align: center;
   cursor: pointer;
}
.img-delete:hover {
   background: white;
   color: black;
}
</style>

<div class="page-title-area">
   <div class="row align-items-center">
      <div class="col-sm-6">
         <div class="breadcrumbs-area clearfix">
            <h4 class="page-title pull-left">Update Follow Us</h4>
         </div>
      </div>
      <div class="col-sm-6 clearfix">
         <div class="search-ar pull-right"></div>
      </div>
   </div>
</div>

<div class="main-content-inner">
   <div class="row">
      <div class="col-12 mt-5">

         <?php if($this->session->flashdata('success_msg')): ?>
         <div class="alert alert-success" role="alert">
            <?= $this->session->flashdata('success_msg'); ?>
         </div>
         <?php endif; ?>

         <?php if($this->session->flashdata('error_msg')): ?>
         <div class="alert alert-danger" role="alert">
            <?= $this->session->flashdata('error_msg'); ?>
         </div>
         <?php endif; ?>

         <div class="card">
            <div class="card-body">
               <h4 class="header-title">Update Follow us
               </h4>

               <?php echo form_open_multipart(admin_url('follow_us/do_fixed_edit'), [
                    'method' => 'post',
                    'id' => 'form1',
                    'autocomplete' => 'off'
                ]); ?>

                <input type="hidden" name="follow_id" value="<?= $follow->id; ?>">

                <div class="form-group">
                <label>Title</label>
                <input class="form-control" type="text" name="title" value="<?= $follow->title; ?>">
                </div>

                <div class="form-group">
                <label>Twitter</label>
                <input class="form-control" type="text" name="twitter_link" value="<?= $follow->twitter_link; ?>">
                </div>

                <div class="form-group">
                <label>LinkedIn</label>
                <input class="form-control" type="text" name="linkedin_link" value="<?= $follow->linkedin_link; ?>">
                </div>

                <div class="form-group">
                <label>Facebook</label>
                <input class="form-control" type="text" name="fb_link" value="<?= $follow->fb_link; ?>">
                </div>

                <div class="form-group">
                <label>Instagram</label>
                <input class="form-control" type="text" name="insta_link" value="<?= $follow->insta_link; ?>">
                </div>

               <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">Update</button>
               <a href="<?= admin_url(); ?>follow_us" class="btn btn-danger mt-4 ml-3">Cancel</a>

               </form>
            </div>
         </div>
      </div>
   </div>
</div>

<?php $this->load->view('admin/include/footer'); ?>
