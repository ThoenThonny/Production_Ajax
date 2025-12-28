<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product CRUD UI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

  <div class="d-flex justify-content-between mb-3">
    <h3>Product List</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
      + Create Product
    </button>
  </div>

  <!-- ================= TABLE ================= -->
  <table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td>
          <img src="https://via.placeholder.com/60" class="rounded">
        </td>
        <td>T-Shirt</td>
        <td>20</td>
        <td>$15</td>
        <td>
          <button class="btn btn-warning btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#editModal">
            Edit
          </button>
          <button class="btn btn-danger btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#deleteModal">
            Delete
          </button>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<!-- ================= CREATE MODAL ================= -->
<div class="modal fade" id="createModal">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Create Product</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form action="#" method="post">
          <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" class="form-control"
                   accept="image/*"
                   onchange="previewImage(this,'createPreview')">
            <img id="createPreview"
                 src="https://via.placeholder.com/150"
                 class="mt-3 rounded border"
                 style="max-width:150px;">
          </div>

          <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Qty</label>
            <input type="number" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" class="form-control">
          </div>

          <button type="button" onclick="SaveCreate()" class="btn btn-primary w-100">Save</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="createModal">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5>Create Product</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="createForm" enctype="multipart/form-data">

          <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control"
                   accept="image/*"
                   onchange="previewImage(this)">
            <img id="preview"
                 src="https://via.placeholder.com/150"
                 class="mt-2 rounded border"
                 width="150">
          </div>

          <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="name" class="form-control">
          </div>

          <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" class="form-control">
          </div>

          <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control">
          </div>

          <button type="button" class="btn btn-primary w-100" onclick="SaveCreate()">
            Save
          </button>

        </form>
      </div>

<!-- ================= DELETE MODAL ================= -->
<div class="modal fade" id="deleteModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5>Delete Product</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <p>Are you sure you want to delete this product?</p>
        <button class="btn btn-danger">Yes, Delete</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<!-- ================= JAVASCRIPT ================= -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


</body>
</html>
<script>
    function previewImage(input) {
  const preview = document.getElementById("preview");
  const reader = new FileReader();
  reader.onload = e => preview.src = e.target.result;
  reader.readAsDataURL(input.files[0]);
}
    const SaveCreate = ()=>{
        // create ajax
        $.ajax({
            type: "POST",
            url:"createProduct.php",
            data: FormData,
            dataType : "json",
            success:function(respon){
                if(respon.status === 200){
                    alert('Save True');
                }
            }
        })
    }
</script>
