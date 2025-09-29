@extends('students.master')

@section('content')

@if($messsage = Session::get('message'))
    <div class="alert alert-success">
        {{ $message }}
    </div>

@endif

<div class = "container mt-5">
    <h1 class = "text-primary mt-3 mb-4 text-center"><b>Quản lý sinh viên</b></h1>
</div>

<div class = "card">
    <div class="card-harder">
        <div class="row">
            <div class="col col-md-6"><b></b></div>
            <div class="col col-md-6">
                <a href="{{ route('students.create') }}" class="btn btn-primary float-end">Thêm mới</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Mã sinh viên</th>
                <th>Tên sinh viên</th>
                <th>Địa chỉ Email</th>
                <th>Giới tính</th>
                <!--<th>ClassID</th>-->
                <th>Lớp</th>
                <th>Thao tác</th>
            </tr>
            @if(count($students) > 0)

                @foreach($students as $row)

                    <tr>
                        <td>{{ $row->StudentID }}</td>
                        <td>{{ $row->StudentName }}</td>
                        <td>{{ $row->StudentEmail }}</td>
                        <!--<td>{{ $row->StudentGender }}</td>-->
                        <td> @if ($row->StudentGender == 0) Nam @else Nữ @endif</td>
                        <!-- <td>{{ $row->ClassRoomID }}</td> -->
                        <td>{{ $row->classroom->ClassRoomName }}</td>
                        <td>
                            <form method="post" action="{{ route('students.destroy', $row->StudentID) }}">
                                @csrf
                                @method('DELETE')
                                <a href="{{ route('students.show', $row->StudentID) }}" class="btn btn-info">Xem chi tiết</a>
                                <a href="{{ route('students.edit', $row->StudentID) }}" class="btn btn-warning">Sửa</a>
                                <input type="submit" class="btn btn-danger btn-sm" value="Xóa" />
                            </form>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="6" class="text-center">Không có dữ liệu</td>
                </tr>
            @endif
        </table>
        {!! $students->links() !!}
    </div>
</div>
@endsection