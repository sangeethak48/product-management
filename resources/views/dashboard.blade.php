@extends('layout.app')
@section('title', 'dashboard')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 600;
        color: #333;
    }

    .add-btn {
        width: auto;
        padding: 8px 18px;
        border-radius: 6px;
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 6px;
    }

    .form-control {
        height: 42px;
        border-radius: 6px;
    }

    textarea.form-control {
        height: 90px;
        resize: none;
    }

    .table-card {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f5f5f5;
        padding: 12px;
        text-align: left;
        color: #333;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }
</style>

<div class="page-header">
    <h1>Products</h1>

    <button type="button"
            class="btn btn-primary add-btn"
            data-bs-toggle="modal"
            data-bs-target="#exampleModal"
            onclick="openAddModal()">
        Add Product
    </button>
</div>

<div class="modal fade" id="exampleModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5">Add Product</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="addprdfrm" method="POST" action="{{ url('/products') }}">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category id</label>
                        <input type="number" name="category_id" class="form-control" required>
                        </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Close
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save Product </button>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            {{-- products list here --}}
        </tbody>
    </table>
</div>

<script>
    function openAddModal() {
        document.getElementById('addprdfrm').reset();
        document.getElementById('addprdfrm').action = "{{ url('/products') }}";
    }
</script>

@endsection