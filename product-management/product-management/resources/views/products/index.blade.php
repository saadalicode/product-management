<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Product Management</h1>

        <div class="card mb-4">
            <div class="card-header">Add Product</div>
            <div class="card-body">
                <form id="addProductForm">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" step="0.01" class="form-control" id="price" required>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Product List</div>
            <div class="card-body">
                <table class="table table-striped" id="productTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editProductForm">
                        <input type="hidden" id="edit_product_id">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="edit_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_price" class="form-label">Price</label>
                            <input type="number" step="0.01" class="form-control" id="edit_price" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_quantity" class="form-label">Quantity</label>
                            <input type="number" class="form-control" id="edit_quantity" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="updateProduct">Update Product</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function() {
            const editProductModal = new bootstrap.Modal(document.getElementById('editProductModal'));

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function fetchProducts() {
                $.ajax({
                    url: '/api/products',
                    method: 'GET',
                    success: function(response) {
                        let rows = '';
                        const products = response.data || response;

                        $.each(products, function(index, product) {
                            rows += `
                                <tr>
                                    <td>${product.id}</td>
                                    <td>${product.name}</td>
                                    <td>${product.description || '-'}</td>
                                    <td>$${product.price}</td>
                                    <td>${product.quantity}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning edit-product" data-id="${product.id}">Edit</button>
                                        <button class="btn btn-sm btn-danger delete-product" data-id="${product.id}">Delete</button>
                                    </td>
                                </tr>
                            `;
                        });
                        $('#productTable tbody').html(rows);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching products:', error);
                        alert('Error fetching products. Please check console for details.');
                    }
                });
            }

            $('#addProductForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: '/api/products',
                    method: 'POST',
                    data: {
                        name: $('#name').val(),
                        description: $('#description').val(),
                        price: $('#price').val(),
                        quantity: $('#quantity').val(),
                    },
                    success: function(response) {
                        fetchProducts();
                        $('#addProductForm')[0].reset();
                        alert('Product added successfully!');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error adding product:', error);
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errorMsg = 'Please fix the following errors:\n';
                            for (let field in xhr.responseJSON.errors) {
                                errorMsg += xhr.responseJSON.errors[field][0] + '\n';
                            }
                            alert(errorMsg);
                        } else {
                            alert('Error adding product. Please check console for details.');
                        }
                    }
                });
            });

            $(document).on('click', '.delete-product', function() {
                if (!confirm('Are you sure you want to delete this product?')) {
                    return;
                }

                let productId = $(this).data('id');
                $.ajax({
                    url: `/api/products/${productId}`,
                    method: 'DELETE',
                    success: function(response) {
                        fetchProducts();
                        alert('Product deleted successfully!');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting product:', error);
                        alert('Error deleting product. Please check console for details.');
                    }
                });
            });

            $(document).on('click', '.edit-product', function() {
                let productId = $(this).data('id');

                $.ajax({
                    url: `/api/products/${productId}`,
                    method: 'GET',
                    success: function(response) {
                        const product = response.data || response;

                        $('#edit_product_id').val(product.id);
                        $('#edit_name').val(product.name);
                        $('#edit_description').val(product.description || '');
                        $('#edit_price').val(product.price);
                        $('#edit_quantity').val(product.quantity);

                        editProductModal.show();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching product details:', error);
                        alert('Error fetching product details. Please check console for details.');
                    }
                });
            });

            $('#updateProduct').click(function() {
                let productId = $('#edit_product_id').val();

                $.ajax({
                    url: `/api/products/${productId}`,
                    method: 'PUT',
                    data: {
                        name: $('#edit_name').val(),
                        description: $('#edit_description').val(),
                        price: $('#edit_price').val(),
                        quantity: $('#edit_quantity').val(),
                    },
                    success: function(response) {
                        editProductModal.hide();
                        fetchProducts();
                        alert('Product updated successfully!');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error updating product:', error);
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errorMsg = 'Please fix the following errors:\n';
                            for (let field in xhr.responseJSON.errors) {
                                errorMsg += xhr.responseJSON.errors[field][0] + '\n';
                            }
                            alert(errorMsg);
                        } else {
                            alert('Error updating product. Please check console for details.');
                        }
                    }
                });
            });

            fetchProducts();
        });
    </script>
</body>

</html>
