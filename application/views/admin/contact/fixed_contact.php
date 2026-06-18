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
            <h4 class="page-title pull-left">Update Fixed Contact</h4>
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
               <h4 class="header-title">Update Fixed Contact
                  <!-- <a href="<?= admin_url(); ?>contact" class="btn btn-danger float-right">Back</a> -->
               </h4>

               <?php echo form_open_multipart(admin_url() . 'contact/do_fixed_edit', [
                     'method' => 'post',
                     'name' => 'form1',
                     'id' => 'form1',
                     'class' => 'form-frame',
                     'autocomplete' => "off"
               ]); ?>

                <input type="hidden" value="<?php echo $contactInfo->id; ?>" name="contact_id" id="contact_id" />

               <div class="form-group">
                  <label for="title" class="col-form-label"> Title </label>
                  <input class="form-control" type="text" name="title" id="title" value="<?php echo $contactInfo->title; ?>" >
               </div>
               <div class="form-group">
                  <label for="email" class="col-form-label">Email </label>
                  <input class="form-control" type="text" name="email" id="email" value="<?php echo $contactInfo->email; ?>"> 
               </div>
                <div class="form-group">
                  <label for="phone_no" class="col-form-label">Phone No </label>
                  <input class="form-control" type="number" name="phone_no" id="phone_no" value="<?php echo $contactInfo->phone_no; ?>"> 
               </div>
                <div class="form-group">
                  <label for="address" class="col-form-label"> Address </label>
                  <input class="form-control" type="text" name="address" id="address" value="<?php echo $contactInfo->address; ?>"> 
               </div>
               <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">Update</button>
               <a href="<?= admin_url(); ?>contact" class="btn btn-danger mt-4 ml-3">Cancel</a>

               </form>
            </div>
         </div>
      </div>
   </div>
</div>

<?php $this->load->view('admin/include/footer'); ?>
