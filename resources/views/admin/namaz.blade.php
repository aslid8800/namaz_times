<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Админ – Время Намаза</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts + Icons -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Bootstrap + Custom CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="wrapper d-flex align-items-stretch">

    <!-- SIDEBAR -->
    <nav id="sidebar">
        <div class="custom-menu">
            <button type="button" id="sidebarCollapse" class="btn btn-primary"></button>
        </div>
        <div class="img bg-wrap text-center py-4" style="background-image: url({{ asset('images/bg_1.jpg') }});">
            <div class="user-logo">
                <h3>Admin Panel</h3>
                <div class="img" style="background-image: url({{ asset('images/test.jpg') }});"></div>
            </div>
        </div>
        <ul class="list-unstyled components mb-5">
            <li class="active"><a href="#"><span class="fa fa-clock-o mr-3"></span> Время намаза</a></li>
            <li><a href="#"><span class="fa fa-mosque mr-3"></span> Мечети</a></li>
            <li><a href="#"><span class="fa fa-city mr-3"></span> Города</a></li>
            <li><a href="#"><span class="fa fa-cogs mr-3"></span> Настройки</a></li>
            <li><a href="#"><span class="fa fa-sign-out mr-3"></span> Выход</a></li>
        </ul>
    </nav>

    <!-- MAIN CONTENT -->
    <div id="content" class="p-4 p-md-5 pt-5">
        <h2 class="mb-4">🕓 Время намаза – Душанбе</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>Намаз</th>
                <th>Время</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($namazTimes as $namaz)
                <tr>
                    <td>{{ $namaz->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($namaz->time)->format('H:i') }}</td>
                    <td>
                        <button
                            class="btn btn-sm btn-primary edit-btn"
                            data-id="{{ $namaz->id }}"
                            data-name="{{ $namaz->name }}"
                            data-time="{{ $namaz->time }}"
                        >Изменить</button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="editNamazModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.namaz.update') }}">
                @csrf
                <input type="hidden" name="id" id="namaz-id">
                <div class="modal-header">
                    <h5 class="modal-title">Изменить время намаза</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="namaz-name" class="form-label">Намаз</label>
                        <input type="text" class="form-control" id="namaz-name" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="namaz-time" class="form-label">Время</label>
                        <input type="time" class="form-control" id="namaz-time" name="time"  >
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <button class="btn btn-success">Сохранить</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS -->
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/popper.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/main.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom Script -->
<script>
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const time = this.dataset.time;

            document.getElementById('namaz-id').value = id;
            document.getElementById('namaz-name').value = name;
            document.getElementById('namaz-time').value = time.substring(0, 5);


            const modal = new bootstrap.Modal(document.getElementById('editNamazModal'));
            modal.show();
        });
    });
</script>
</body>
</html>
