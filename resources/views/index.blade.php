<!DOCTYPE html>
<html>

<head>
    <title>Food Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <div class="container mt-5 d-flex justify-content-between mb-4">
        <h2 class="fw-bold">Restaurant Food Management</h2>
        <button id="addFoodBtn" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#foodModal">
            Add Food
        </button>
    </div>

    <table class="table table-bordered table-hover bg-white shadow-sm container">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Description</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="foodTable">
            @foreach($foods as $f)
            <tr>
                <td>{{$f->id}}</td>
                <td><img class="rounded-pill" src="{{ asset('storage/'.$f->image) }}" width="60" alt="{{$f->image}}"></td>
                <td>{{$f->name}}</td>
                <td>$ {{$f->price}}</td>
                <td>{{$f->qty}}</td>
                <td>{{$f->description}}</td>
                <td>${{ $f->price * $f->qty }}</td>
                <td>
                    <button class="btn btn-warning edit-btn"
                        data-id="{{$f->id}}"
                        data-name="{{$f->name}}"
                        data-price="{{$f->price}}"
                        data-qty="{{$f->qty}}"
                        data-description="{{$f->description}}"
                        data-bs-toggle="modal" data-bs-target="#foodModal">
                        Edit
                    </button>
                    <a href="/foods/delete/{{$f->id}}" class="btn btn-danger">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Modal -->
    <div class="modal fade" id="foodModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="foodForm" action="/foods/store" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 id="modalTitle">Add Food</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" id="foodName" name="name" class="form-control mb-2" placeholder="Food Name">
                        <input type="text" id="foodPrice" name="price" class="form-control mb-2" placeholder="Price">
                        <input type="text" id="foodQty" name="qty" class="form-control mb-2" placeholder="Quantity">
                        <input type="file" id="foodImage" name="image" class="form-control mb-2">
                        <textarea id="foodDescription" name="description" class="form-control" placeholder="Description"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="saveBtn" class="btn btn-success">Save</button>
                        <button type="submit" id="updateBtn" class="btn btn-warning d-none">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // When clicking an Edit button
            $('.edit-btn').click(function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const price = $(this).data('price');
                const qty = $(this).data('qty');
                const description = $(this).data('description');

                $('#modalTitle').text('Update Food');
                $('#saveBtn').addClass('d-none');
                $('#updateBtn').removeClass('d-none');
                $('#foodForm').attr('action', `/foods/update/${id}`);
                $('#foodName').val(name);
                $('#foodPrice').val(price);
                $('#foodQty').val(qty);
                $('#foodDescription').val(description);
            });

            // When clicking Add Food button
            $('#addFoodBtn').click(function() {
                $('#modalTitle').text('Add Food');
                $('#saveBtn').removeClass('d-none');
                $('#updateBtn').addClass('d-none');
                $('#foodForm').attr('action', '/foods/store');
                $('#foodForm')[0].reset();
            });

            // Reset modal when closed
            $('#foodModal').on('hidden.bs.modal', function() {
                $('#modalTitle').text('Add Food');
                $('#saveBtn').removeClass('d-none');
                $('#updateBtn').addClass('d-none');
                $('#foodForm').attr('action', '/foods/store');
                $('#foodForm')[0].reset();
            });
        });
    </script>

</body>

</html>