
<x-layout>
    <x-slot name="title">Jobs listing</x-slot>
    <h1>Available Jobs</h1>
    <ul>
        @if(count($jobs))
            @foreach($jobs as $job)
                <li>{{$job->title}}</li>
            @endforeach
        @else
            <h4>No Job available</h4>
        @endif
    </ul>

</x-layout>
