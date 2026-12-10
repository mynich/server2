@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <h1>Контакты</h1>

    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%;">
        <thead style="background: #eee;">
            <tr>
                <th>Тип</th>
                <th>Значение</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contacts as $type => $value)
                <tr>
                    <td>{{ $type }}</td>
                    <td>{{ $value }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection