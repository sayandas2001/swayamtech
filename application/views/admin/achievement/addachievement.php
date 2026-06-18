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
   .pip {
   display: inline-block;
   margin: 10px 10px 0 0;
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
            <h4 class="page-title pull-left">New Achievement </h4>
         </div>
      </div>
      <div class="col-sm-6 clearfix">
         <div class="search-ar pull-right">
         </div>
      </div>
   </div>
</div>

<div class="main-content-inner">
   <div class="row">
      <div class="col-12 mt-5">
         <?php if($this->session->flashdata('error_msg')!=""){ ?>
         <div class="alert alert-danger" role="alert">
            <?php echo $this->session->flashdata('error_msg'); ?>
         </div>
         <?php } ?>
         <div class="card">
            <div class="card-body">
               <h4 class="header-title">Create New Clients & Projects
                  <a href="<?= admin_url(); ?>achievement" class="btn btn-danger float-right">Back</a>
               </h4>
               <?php 
                  echo form_open_multipart(admin_url().'achievement/add', array('method'=>'post','name'=>'form1', 'id'=>'form1','class'=>'form-frame', 'autocomplete'=>"off"));
                  ?>
               <div class="form-group">
                  <label for="title" class="col-form-label">Title </label>
                  <input class="form-control" type="text" name="title" id="title" >
               </div>
               <div class="form-group">
                  <label for="name" class="col-form-label">Name </label>
                <input class="form-control" type="text" name="name" id="name" >
               </div>
               <div class="form-group">
                  <label for="description" class="col-form-label">Description </label>
                <textarea class="form-control" type="text" name="description" id="description"></textarea>
               </div>
               <div class="form-group">
                  <label for="image" class="col-form-label"> Image </label>
                  <input class="form-control" type="file" name="image" id="image" >
               </div>
               <div class="form-group">
                  <label for="image2" class="col-form-label"> Image 2 </label>
                  <input class="form-control" type="file" name="image2" id="image2" >
               </div>
               <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4" >Submit</button>
               <a href="<?= admin_url(); ?>achievement" class="btn btn-danger mt-4 ml-3">Cancel</a>
               </form>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('description', {
        height: 300
    });
</script>

<!-- main content area end -->
<!-- footer area start-->
<?php $this->load->view('admin/include/footer'); ?>