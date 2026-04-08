<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="index.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h3>Product</h3>
        <button type="submit" class="btn btn-primary btnAdd float-end">Add Product</button>
    </div>
    <div class="container-fluid mt-5">
        <table class="table table-hover text-center mt-5 ">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Discount</th>
                    <th>Payment</th>
                    <th>Thumbnail</th>
                    <th>Action</th>
                </tr>
            </thead>
           <tbody>
           <?php 
            include'fuction.php';
             user_Product();
            ?>
           </tbody>
        </table>
        <div class=" modals container-fluid">
           <form action="" method="post" enctype="multipart/form-data">
            <h2 class="title"></h2>
             <input type="hidden" name="hide_id" id="hide_id">
            <div class=" form-grop mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" class="form-control" id="name" name="name">
            </div>
           
            <div class="form-grop mb-3">
                <label for="price" class="form-label">Price:</label>
                <input type="price" class="form-control" id="price" name="price">
            </div>
            <div class="form-grop mb-3">
                <label for="qty" class="form-label">Quantity:</label>
                <input type="qty" class="form-control" id="qty" name="qty">
            </div>
            <div class="form-grop mb-3">
                <label for="thumbnail" class="form-label">Thumbnail:</label>
                <input type="file" class="form-control" name="thumbnail">
                <input type="hidden" id="hide_image" name="hide_image">
            </div>
            <div class="form-grop gap-3 d-flex mb-3">
                <button type="submit" class="btn btn-primary" id="btnSave" name="save">Seve</button>
                <button type="submit" name="btnEdit" class="btn btn-success btnEdit">Edit</button>
                <button type="button" class="btn btnCancel btn-danger">Cancel</button>
            </div>
           </form>
    </div>
    <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body bg-Light">
        <form action="" method="post" class="h-25 w-100 d-block" style="margin:10px -15px;" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id" class="form-control">
            <button type="button" class=" mt-4 btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="mt-4 btn btn-primary" name="btnDelete">Yes,delete it.</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
<script>
      $(document).ready(function(){
         $('.btnAdd').click(function(){
           $ ('.modals').slideDown(500);
           $('.btnEdit').hide();
           $('#btnSave').show();
           $('.title').html('Add Prodouct');
         })
         $('.btnCancel').click(function(){

            $('.modals').slideUp(500);
         })
         $(document).on('click','.openDelete',function(){
           const product_id=$(this).parents('tr').find('td:nth-child(1)').text();
             $('#id').val(product_id);
         })
         $(document).on('click','#btnEdit',function(){
             const btnEdit=$(this).parents('tr').find('td:nth-child(1)').text();
             $('.modals').slideDown(500);
             $('.btnEdit').show();
             $('#btnSave').hide();
             $('.title').html('Edit Prodouct')
             var tid=$(this).parents('tr').find('td').eq(0).text();
             var tname=$(this).parents('tr').find('td').eq(1).text();
             var tprice=$(this).parents('tr').find('td').eq(2).text();
             var tqty=$(this).parents('tr').find('td').eq(3).text();
             var tImage=$(this).parents('tr').find('img').attr('src');
             var nameImage=tImage.split('/').pop();
             console.log(tid);
           
              $('#hide_id').val(tid);
              $('#name').val(tname);
              $('#price').val(tprice);
              $('#qty').val(tqty);
              $('#hide_image').val(nameImage);
         })

      })
</script>