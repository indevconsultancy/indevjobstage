<title><?= $title; ?></title>
<div id="content-page" class="content-page">
   <div class="container-fluid">
      <div class="row">
         <div class="col-sm-12">
            <div class="iq-card">
               <div class="iq-card-header d-flex justify-content-between">
                  <div class="iq-header-title">
                     <h4 class="card-title">State List</h4>
                  </div>
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item">Listing</li>
                        <li class="breadcrumb-item active" aria-current="page">State List</li>
                     </ol>
                  </nav>
               </div>

               <div class="iq-card-body">
                  <div class="table-responsive">
                     <div class="row justify-content-between">
                        <div class="col-sm-12 col-md-8">
                           <div id="user_list_datatable_info" class="dataTables_filter">
                              <form class="mr-3 position-relative">
                                 <div class="form-row">
                                    <div class="col-sm-4">
                                       <select class="form-control mb-sm-2" name="state_id">
                                          <option value="">Select State Name</option>
                                          <?php
                                          foreach ($state as $row) { ?>
                                             <option value="<?= $row['state_id'] ?>"><?= $row['state_name'] ?></option>
                                          <?php } ?>
                                       </select>
                                    </div>
                                    <div class="col-sm-4">
                                       <input type="text" name="searchname" class="form-control mb-sm-2" placeholder="Enter District Name" value="">
                                    </div>
                                    <div class="col-sm-4">
                                       <button type="submit" name="search" class="btn btn-primary filter-button mb-sm-2" value="Search"> <i class="fa fa-search"></i> Search</button>
                                    </div>
                                 </div>

                              </form>
                           </div>
                        </div>
                        <div class="col-sm-12 col-md-4">
                           <div class="user-list-files d-flex float-right">
                              <a href="<?= base_url('add-district') ?>" class="chat-icon-delete">
                                 Add New District
                              </a>
                           </div>
                        </div>

                     </div>
                     <h4>Total Record (s): <?= $pager->getTotal() ?></h4>
                     <?php if (session()->getFlashdata('msg')) : ?>
                        <div class="alert alert-success alert-dismissible mt-3" role="alert">
                           <span type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></span>
                           <?php
                           $session = Session();
                           $errorMsg = $session->get('msg'); ?>
                           <?php
                           echo $errorMsg;
                           ?>
                        </div>
                     <?php endif; ?>
                     <table id="user-list-table" class="table table-striped table-bordered mt-4" role="grid" aria-describedby="user-list-page-info">
                        <thead>
                           <tr>
                              <th>S.No.</th>
                              <th>District Name</th>
                              <th>State Name</th>
                              <th>Action </th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                           foreach ($district as $key => $row) { ?>
                              <tr>
                                 <td><?php if (isset($_GET['page']) && $_GET['page'] > 1) {
                                          echo ($per_page * $_GET['page'] - $per_page) + $key + 1;
                                       } else {
                                          echo $key + 1;
                                       }; ?></td>
                                 <td><?= $row['district_name'] ?></td>
                                 <td><?= $row['state_name'] ?></td>
                                 <td>
                                    <div class="flex align-items-center list-user-action">
                                       <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" href="<?= base_url('edit-district') ?>/<?= $row['district_id'] ?>"><i class="ri-pencil-line"></i></a>
                                       <a data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete" href="<?= base_url('delete-district') ?>/<?= $row['district_id'] ?>"><i class="ri-delete-bin-line"></i></a>
                                    </div>
                                 </td>
                              </tr>
                           <?php } ?>
                        </tbody>
                     </table>
                  </div>
                  <div class="row ">
                     <div class="col-sm-12">
                        <div class="d-sm-flex justify-content-between mt-3">
                           <div id="user-list-page-info" class="">
                              <div class="user-list-files d-flex float-left">
                                 <a href="<?=base_url('district-export') ?>" class="chat-icon-video ml-0">
                                    Export
                                 </a>
                              </div>
                           </div>
                           <div class="user-list-files  float-center">
                              <form method="get">
                                 <div class="d-flex align-items-center justify-content-between">
                                    <label class="mr-1 mt-1">Show </label>
                                    <select name="per_page" class="form-control form-control-sm  mr-1" onchange="changePerPage(this.value)">
                                       <option value="10" <?php echo $per_page == 10 ? 'SELECTED' : ''; ?>>10</option>
                                       <option value="50" <?php echo $per_page == 50 ? 'SELECTED' : ''; ?>>50</option>
                                       <option value="100" <?php echo $per_page == 100 ? 'SELECTED' : ''; ?>>100</option>
                                    </select>
                                    <label class="m-0">Entries</label>
                                 </div>
                              </form>
                           </div>
                           <div class=" float-right">
                              <?= $pager->links(); ?>
                           </div>
                        </div>

                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>