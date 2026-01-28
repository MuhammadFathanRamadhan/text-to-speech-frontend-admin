@include('partials.header')

<body>

    <!-- ======= Header ======= -->
    @include('partials.topbar')

    <!-- ======= Sidebar ======= -->
    @include('partials.sidebar')
    @include('sweetalert::alert')

    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Data Tables</h1>
            <nav>
                <ol class="breadcrumb">
                  
                    <li class="breadcrumb-item">Users</li>
                    <li class="breadcrumb-item active">Data</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Data Users</h5>
                            <!-- Table with stripped rows -->
                            <table class="table datatable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $d)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $d['nama_pengguna'] }}</td>
                                            <td>{{ $d['email'] }}</td>
                                            <td>
                                                <a href="{{ route('delete', $d['id_user']) }}" class="btn btn-danger" onclick="deleteConfirmation(event)">Delete</a>
                                                <button class="btn btn-secondary detail-button"
                                                        data-bs-toggle="modal" data-bs-target="#detail"
                                                        data-id-user={{ $d['id_user'] }}
                                                        data-username={{ $d['nama_pengguna'] }}
                                                        data-email={{ $d['email'] }}
                                                        >
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                            height="16" fill="currentColor"
                                                            class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                            <path
                                                                d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                            <path fill-rule="evenodd"
                                                                d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z" />
                                                        </svg>
                                                    </button>
                                        </tr>
                                        
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- End Table with stripped rows -->

                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main><!-- End #main -->
    <div class="modal fade text-left" id="detail" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel1">Dokumen Pengajuan</h5>
                <button type="button" class="close rounded-pill" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-md">
                    <form action="{{ route('update') }}" method="POST">
                        @method('PUT')
                        @csrf
                        <div class="row">
                            <div class="col">
                                <tr>
                                    <td><label for="id_user" class="form-label">ID User</label>
                                    </td>
                                    <td><input type="text" name="id_user" class="form-control"
                                            id="id_user" readonly></td>
                                </tr>
                                <tr>
                                    <td><label for="username" class="form-label">Username</label>
                                    </td>
                                    <td><input type="text" name="username" class="form-control"
                                            id="username"></td>
                                </tr>
                                <tr>
                                    <td><label for="email" class="form-label">Email</label>
                                    </td>
                                    <td><input type="text" name="email" class="form-control"
                                            id="email"></td>
                                </tr>
                                <tr>
                                    <td>
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control"
                                            id="password" >
                                    </td>
                                </tr>
                            </div>
                        </div>

                </table>


            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary ms-1" data-bs-dismiss="modal">
                    <i class="bx bx-check d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Accept</span>
                </button>

                <button type="button" class="btn" data-bs-dismiss="modal">
                    <i class="bx bx-x d-block d-sm-none"></i>
                    <span class="d-none d-sm-block">Close</span>
                </button>

            </div>
            </form>
        </div>
    </div>
</div>
    <!-- ======= Footer ======= -->
    

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    @include('partials.scripts')

</body>
<script>
    $(document).ready(function() {
        $(".detail-button").click(function() {
            var id_user=$(this).data('id-user')
            var username=$(this).data('username')
            var email=$(this).data('email')
            $('#id_user').val(id_user)
            $('#username').val(username)
            $('#email').val(email)
            $("#detail").modal("show");
            console.log(id_user, username, email)
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    function deleteConfirmation(event) {
        event.preventDefault(); // prevent form submit
        var form = event.target.form; // storing the form
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = event.target.href;
            }
        })
    }
</script>

</html>
