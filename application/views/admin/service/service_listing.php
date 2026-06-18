<?php $this->load->view('admin/include/head'); ?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<style>
   a.btn:hover {
      -webkit-transform: scale(1.1);
      -moz-transform: scale(1.1);
      -o-transform: scale(1.1);
   }
   a.btn {
      -webkit-transform: scale(0.8);
      -moz-transform: scale(0.8);
      -o-transform: scale(0.8);
      -webkit-transition-duration: 0.5s;
      -moz-transition-duration: 0.5s;
      -o-transition-duration: 0.5s;
   }
</style>
<div class="page-title-area">
   <div class="row align-items-center">
      <div class="col-sm-6">
         <div class="breadcrumbs-area clearfix">
            <h4 class="page-title pull-left">
               Service List
            </h4>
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
         <?php if ($this->session->flashdata('success_msg') != "") { ?>
         <div class="alert alert-success" role="alert">
            <?php echo $this->session->flashdata('success_msg'); ?>
         </div>
         <?php } ?>
         <div class="card">
            <div class="card-body">
               <h4 class="header-title">service List
                  <a href="<?= admin_url() ?>service/add" class="btn btn-info float-right">+ Add New Service</a>
               </h4>
               <div class="single-table">
                  <div class="col-sm-12 table-responsive">
                     <table class="table table-striped table-bordered" width="100%">
                        <thead class="bg-light text-capitalize">
                           <tr>
                              <th>Title</th>
                              <th>Description</th>
                              <th>Image</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($allservice)) {
                            foreach($allservice as $value) { ?>
                                <tr>
                                    <td><?php echo $value->title; ?></td>
                                    <td><?php echo $value->description; ?></td>
                                    <td>
                                        <?php if ($value->service_image != (null || '')) : ?>
                                        <img src="<?php echo base_url('uploads/service/'. $value->service_image); ?>" style="height: 79px; width: 104px;">
                                        <?php else : ?>
                                        <?php endif; ?> 
                                    </td>
                                    <td>
                                        <a href="<?php echo admin_url(); ?>service/update/<?php echo $value->id; ?>">
                                            <span class="glyphicon glyphicon-edit"></span>
                                        </a>
                                        <!-- <a href="<?php echo admin_url(); ?>service/delete/<?php echo $value->id; ?>">
                                            <span class="glyphicon glyphicon-trash"></span>
                                        </a> -->
                                        <a href="<?php echo admin_url(); ?>service/delete/<?php echo $value->id; ?>"
                                          onclick="return confirm('Are you sure you want to delete this service?');">
                                          <span class="glyphicon glyphicon-trash"></span>
                                       </a>
                                    </td>
                                </tr>
                           <?php } } else { ?>
                            <tr><td colspan="4" style="text-align: center;">No data found.</td></tr>
                            <?php } ?>
                        </tbody>
                     </table>
                     <?php echo $this->pagination->create_links(); ?>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<?php $this->load->view('admin/include/footer'); ?>