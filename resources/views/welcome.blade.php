<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            @vite(['resources/css/app.css', 'resources/js/app.js'])    
    </head>
    <body class="bg-gray-100">
        <div class="flex justify-center">
            <div class="w-6/12 bg-white p-5 rounded-lg mt-4">
                <table class="border-1 border-gray-300 w-full">
                    <h1 class="text-center font-bold text-2xl mb-2 text-green-500">Student Record Viewer</h1>
                    <tr class="border-1 border-gray-200">
                        <th class="border-1 border-gray-200">S/N</th>
                        <th class="border-1 border-gray-200">Name</th>
                        <th class="border-1 border-gray-200">Class</th>
                        <th class="border-1 border-gray-200">Gender</th>
                        <th class="border-1 border-gray-200">Created At</th>
                    </tr>
                    @if ($students->count())
                        @foreach($students as $student)
                            <tr class="border-1 border-gray-200">
                                <td class="border-1 border-gray-200 p-2">{{$student->id}}</td>
                                <td class="border-1 border-gray-200 p-2">{{$student->name}}</td>
                                <td class="border-1 border-gray-200 p-2">{{$student->class}}</td>
                                <td class="border-1 border-gray-200 p-2">{{$student->gender}}</td>
                                <td class="border-1 border-gray-200 p-2">{{$student->created_at->diffForHumans()}}</td>
                            </tr>
                        @endforeach
                    @else 
                    <h1>No record(s)...</h1>
                    @endif
                </table>
            </div>
        </div>
    </body>
</html>
