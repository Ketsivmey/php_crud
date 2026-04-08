<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h2>Product</h2>
        <div class="button float-end">
           <button class="btn btn-primary" id="btnadd"><i class="bi bi-person-plus-fill">ADD</i></button>
        </div>
    </div>
    <div class="box-table">
    <table class="table table-bordered table-sm w-75" style="margin-left: 200px; margin-top: 80px;">
        <thead>
        <tr class="table-primary" style=" border: 1px solid black;">
                <th>ID</th>
                <th>Name</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
                <th>Discount</th>
                <th>Payment</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php   
            include('function.php');
            InsertData();
            ?>
        </tbody>
           
            <!-- <tr>
                <td>1</td>
                <td>String</td>
                <td>5</td>
                <td>5.5</td>
                <td>27.5</td>
                <td>10</td>
                <td>15.5</td>
                <td>jfhhf</td>
                <td>
                    <button type="submit" class="btn btn-danger">Delete</button>
                    <button type="submit" class="btn btn-success">Edit</button>
                </td>
            </tr> -->
        </table>
    </div>
  <div class="container-fluid" id="drop">
      <form action="" method="post" enctype="multipart/form-data">
        <h2 class="title ms-5" id="txt"></h2>
        <div class="form-group">
          <input type="hidden" name="h_id" id="hi_id">
            <label for="" class="form-label">Name</label>
            <input type="text" class="form-control" name="username" id="name">
        </div>
        <div class="form-group">
            <label for="" class="form-label">Qty</label>
            <input type="text" class="form-control" name="qty" id="sqty">
        </div>
        <div class="form-group">
            <label for="" class="form-label">Price</label>
            <input type="text" class="form-control" name="price" id="uprice">
        </div>
        <div class="form-group">
            <label for="" class="form-label">Image</label>
            <input type="file" class="form-control" name="image" id="uimage">
            <input type="hidden" name="hid_img" id="h_img">
        </div>
        <div class="form-group mt-3">
            <button type="submit" name="btnsubmit" class="btn btn-primary" id="s_mit">Submit</button>
            <button type="submit" name="btnedit" class="btn btn-success e_dit">Edit</button>
            <button type="button" class="btn btn-danger ms-3" id="cancel">Cancel</button>
        </div>
        
      </form>
  </div>
  <!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="" method="post" class="h-25 w-100 d-block" style="margin:10px -15px;" enctype="multipart/form-data">
        <input type="hidden" name="id" id="u_id">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="btndelete" class="btn btn-primary">Yes</button>
        </form>
      
      </div>
    
    </div>
  </div>
</div>

</body>
</html>
<script>
    $(document).ready(function(){
      $("#btnadd").click(function(){
        $("#drop").slideDown(500);
        $("#s_mit").show();
        $(".e_dit").hide();
        $("#txt").html("Add Prouct");
      }); 
      $("#cancel").click(function(){
         $("#drop").slideUp(500);
      }); 
      $(document).on('click','#delete',function(){
        const id=$(this).parents('tr').find('td:nth-child(1)').text();
        $('#u_id').val(id);
      }) 
      $(document).on('click','#edit',function(){
        $("#drop").slideDown(500);
        $(".e_dit").show();
        $("#s_mit").hide();
        $("#txt").html("Edit Product");
        const e_id=$(this).parents('tr').find('td:nth-child(1)').text();
        const e_name=$(this).parents('tr').find('td:nth-child(2)').text();
        const e_qty=$(this).parents('tr').find('td:nth-child(3)').text();
        const e_price=$(this).parents('tr').find('td:nth-child(4)').text();
        const e_image = $(this).parents('tr').find('img').attr('src');
        const name_image = e_image.split('/').pop();
        console.log(name_image);

        $("#hi_id").val(e_id);
        $('#name').val(e_name);
        $('#sqty').val(e_qty); 
        $('#uprice').val(e_price);
        $('#h_img').val(name_image);
      })
    });
</script>