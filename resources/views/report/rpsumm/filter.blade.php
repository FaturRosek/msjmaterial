@extends('layouts.app', ['class' => 'g-sidenav-show bg-gray-100'])
{{-- section content --}}
@section('content')
    @include('layouts.navbars.auth.topnav', ['title' => ''])
    <div class="card shadow-lg mx-4">
        <div class="card-body p-3">
            <div class="row gx-4">
                <div class="col-lg">
                    <div class="nav-wrapper">
                        {{-- check authorize add --}}
                        @if ($authorize->add == '1')
                            {{-- button execute --}}
                            <button class="btn btn-primary mb-0"
                                onclick="event.preventDefault(); document.getElementById('{{ $dmenu }}-form').submit();"><i
                                    class="fas fa-bolt me-1"> </i><span class="font-weight-bold">Execute</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-5">
                <div class="card">
                    <form role="form" method="POST" action="{{ URL::to($url_menu) }}" id="{{ $dmenu }}-form">
                        @csrf
                        <div class="card-body">
                            <p class="text-uppercase text-sm">Filter {{ $title_menu }}</p>
                            <hr class="horizontal dark mt-0">
                            <div class="row">
                                {{-- <div class="row mb-3">
                                    <div class="col-lg-4">
                                        <label for="inputdate" class="form-label">Bulan</label>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="input-group">
                                            <select name="report-filter-month" class="form-select">
                                                <option value="">ALL</option>
                                                @foreach ($months as $m)
                                                    <option value="{{ $m['id'] }}"
                                                        {{ $selectedMonth == $m['id'] ? 'selected' : '' }}>
                                                        {{ $m['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>
                                </div> --}}

                                <div class="col-md-12">
                                    <label for="example-text-input" class="form-control-label">Bulan</label>
                                    <div class="input-group">
                                        <select name="report-filter-month" class="form-select">
                                            <option value="">ALL</option>
                                            @foreach ($months as $m)
                                                <option value="{{ $m['id'] }}"
                                                    {{ $selectedMonth == $m['id'] ? 'selected' : '' }}>
                                                    {{ $m['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <p></p>

                                <div class="col-md-12">
                                    <label for="example-text-input" class="form-control-label">Tahun</label>
                                    <div class="input-group">
                                        <select id="yearSelect" name="report-filter-year" class="form-select">
                                            <option value="">ALL</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}"
                                                    {{ $selectedYear == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- <div class="row mb-3">
                                    <div class="col-lg-4">
                                        <label for="inputdate" class="form-label">Tahun</label>
                                    </div>
                                    <div class="col-lg-8">
                                        <select id="yearSelect" name="report-filter-year" class="form-select">
                                            <option value="">ALL</option>
                                            @foreach ($years as $year)
                                                <option value="{{ $year }}"
                                                    {{ $selectedYear == $year ? 'selected' : '' }}>
                                                    {{ $year }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div> --}}
                                <p></p>
                                <div class="col-md-12">
                                    <label for="example-text-input" class="form-control-label">Upload By</label>
                                    <div class="flex flex-col mb-2 input-group">
                                        <input type="text" name="it_name" class="form-control" value="">
                                        <span class="input-group-text bg-primary text-light" data-bs-toggle="modal"
                                            data-bs-target="#searchModalIT"
                                            style="border-color:#d2d6da;border-left:3px
                                            solid #d2d6da;cursor: pointer;"><i
                                                class="fas fa-search"></i></span>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="searchModalIT" tabindex="-1" role="dialog"
                                        aria-labelledby="searchModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="searchModalLabel">
                                                        List Data
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body table-responsive">
                                                    <table class="table display" id="list_rpsumm_userit">

                                                        <thead class="thead-light" style="background-color: #00b7bd4f;">
                                                            <tr>
                                                                <th width="20px">Action</th>
                                                                <th>Username</th>
                                                                <th>IT Name</th>


                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($it as $i)
                                                                <tr>

                                                                    <td width="20px"><span
                                                                            class="btn badge bg-primary badge-lg"
                                                                            onclick="select_modalIT('{{ $i->username }}')"><i
                                                                                class="bi bi-check-circle me-1"></i>
                                                                            Select</span>
                                                                    </td>

                                                                    <td class="text-sm font-weight-normal">
                                                                        {{ $i->username }}
                                                                    </td>
                                                                    <td class="text-sm font-weight-normal">
                                                                        {{ $i->firstname }}
                                                                    </td>


                                                                </tr>
                                                            @endforeach
                                                        </tbody>

                                                    </table>
                                                </div>

                                                <script>
                                                    $('document').ready(function() {
                                                        $('#list_rpsumm_userit').DataTable();
                                                    })

                                                    function select_modalIT(username) {
                                                        $('input[name="it_name"]').val(username);
                                                        $('#searchModalIT').modal('hide');
                                                    }
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label for="example-text-input" class="form-control-label">Created By</label>
                                    <div class="flex flex-col mb-2 input-group">
                                        <input type="text" name="user_name" class="form-control" value="">
                                        <span class="input-group-text bg-primary text-light" data-bs-toggle="modal"
                                            data-bs-target="#searchModalUser"
                                            style="border-color:#d2d6da;border-left:3px
                                            solid #d2d6da;cursor: pointer;"><i
                                                class="fas fa-search"></i></span>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="searchModalUser" tabindex="-1" role="dialog"
                                        aria-labelledby="searchModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="searchModalLabel">
                                                        List Data
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body table-responsive">
                                                    <table class="table display" id="list_rpsumm_users">

                                                        <thead class="thead-light" style="background-color: #00b7bd4f;">
                                                            <tr>
                                                                <th width="20px">Action</th>
                                                                <th>Username</th>
                                                                <th>Name</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($user as $u)
                                                                <tr>

                                                                    <td width="20px"><span
                                                                            class="btn badge bg-primary badge-lg"
                                                                            onclick="select_modalUser('{{ $u->username }}')"><i
                                                                                class="bi bi-check-circle me-1"></i>
                                                                            Select</span>
                                                                    </td>

                                                                    <td class="text-sm font-weight-normal">
                                                                        {{ $u->username }}
                                                                    </td>
                                                                    <td class="text-sm font-weight-normal">
                                                                        {{ $u->firstname }}
                                                                    </td>


                                                                </tr>
                                                            @endforeach
                                                        </tbody>

                                                    </table>
                                                </div>

                                                <script>
                                                    $('document').ready(function() {
                                                        $('#list_rpsumm_users').DataTable();
                                                    })

                                                    function select_modalUser(username) {
                                                        $('input[name="user_name"]').val(username);
                                                        $('#searchModalUser').modal('hide');
                                                    }
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label for="example-text-input" class="form-control-label">Time</label>
                                    <div class="input-group">
                                        <select name="filter-time" class="form-select">
                                            <option value="">ALL</option>
                                            @foreach ($orderedHours as $oh)
                                                <option value="{{ $oh }}">
                                                    {{ $oh }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>

                                </div>

                                <div class="col-md-12">
                                    <label for="example-text-input" class="form-control-label">ID Mat Group</label>
                                    <div class="flex flex-col mb-2 input-group">
                                        <input type="text" name="matgroup_name" class="form-control" value="">
                                        <span class="input-group-text bg-primary text-light" data-bs-toggle="modal"
                                            data-bs-target="#searchModalMG"
                                            style="border-color:#d2d6da;border-left:3px
                                            solid #d2d6da;cursor: pointer;"><i
                                                class="fas fa-search"></i></span>
                                    </div>
                                    <!-- Modal -->
                                    <div class="modal fade" id="searchModalMG" tabindex="-1" role="dialog"
                                        aria-labelledby="searchModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="searchModalLabel">
                                                        List Data
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body table-responsive">
                                                    <table class="table display" id="list_rpsumm_matgroup">

                                                        <thead class="thead-light" style="background-color: #00b7bd4f;">
                                                            <tr>
                                                                <th width="20px">Action</th>
                                                                <th>Username</th>
                                                                <th>IT Name</th>


                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($matgroupall as $mg)
                                                                <tr>

                                                                    <td width="20px"><span
                                                                            class="btn badge bg-primary badge-lg"
                                                                            onclick="select_modalMG('{{ $mg->value }}')"><i
                                                                                class="bi bi-check-circle me-1"></i>
                                                                            Select</span>
                                                                    </td>

                                                                    <td class="text-sm font-weight-normal">
                                                                        {{ $mg->value }}
                                                                    </td>
                                                                    <td class="text-sm font-weight-normal">
                                                                        {{ $mg->name }}
                                                                    </td>



                                                                </tr>
                                                            @endforeach
                                                        </tbody>

                                                    </table>
                                                </div>

                                                <script>
                                                    $('document').ready(function() {
                                                        $('#list_rpsumm_matgroup').DataTable();
                                                    })

                                                    function select_modalMG(username) {
                                                        $('input[name="matgroup_name"]').val(username);
                                                        $('#searchModalMG').modal('hide');
                                                    }
                                                </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr class="horizontal dark">
                        </div>
                        <div class="card-footer align-items-center pt-0 pb-2">

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script></script>
@endsection
