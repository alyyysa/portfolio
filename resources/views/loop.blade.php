<h3>Contoh Foreach:</h3>
<ul>
    @foreach($projects as $project)
        <li>{{ $project }}</li>
    @endforeach
</ul>

<h3>Contoh For:</h3>
@for($i = 0; $i < 5; $i++)
    <p>Item {{ $i }}</p>
@endfor

<h3>Contoh Forelse:</h3>
<ul>
    @forelse($projects as $project)
        <li>{{ $project }}</li>
    @empty
        <p>Belum ada data project.</p>
    @endforelse
</ul>



