<h1>Edit Profil</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form action="{{ route('profile.update') }}" method="POST">
    @csrf

    <label>Nama</label><br>
    <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}">

    <br><br>
    <button type="submit">Simpan</button>
</form>