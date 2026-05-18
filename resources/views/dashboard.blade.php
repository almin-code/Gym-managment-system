@extends("components/header")

@section("content")

@if(session('success'))
<p class="success-message">{{ session('success') }}</p>
@endif

<section class="dashboard-section">
    <div class="container">
        <div class="dashboard-grid">
            <div class="dashboard-item first">
                <div class="trainers">
                    <h3>Register Trainer</h3>
                </div>
                <div class="trainers-form">
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf

                        @if ($errors->any())
                        <div class="error-message">
                            @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                            @endforeach
                        </div>
                        @endif

                        <div class="basic-info-grid">
                            <div>
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name">
                            </div>
                            <div>
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email">
                            </div>
                        </div>
                        <div>
                            <label for="phone">Phone</label>
                            <input type="phone" name="phone" id="phone">
                        </div>

                        <div>
                            <label for="file" class="file-label">User image
                                <div class="file-zone">
                                    <input type="file" name="image" id="file">
                                    <img src="{{ asset('images/folder.png') }}" alt="">
                                </div>
                            </label>
                        </div>

                        <div>
                            <button type="submit" class="btn-primary">Register Trainer</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="dashboard-item">
                <div class="all-items">
                    <div class="trainers">
                        <h3 class="wrapper-heading">Treneri</h3>
                        @foreach($trainers as $trainer)
                        <div class="user-card">
                            <img src="{{ asset('images/' . $trainer->image) }}" alt="">
                            <div class="user-info">
                                <h5>{{ $trainer->name }}</h5>
                                <p>{{ $trainer->phone }}</p>
                            </div>
                            <div class="btns-wrapper">
                                <form action="{{ route('trainers.destroy', $trainer->id) }}" method="POST">
                                    @method('DELETE')
                                    @csrf
                                    <button class="btn-primary delete">Obrisi trenera</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="users-wrapper">
                        <h3 class="wrapper-heading">Useri</h3>
                        @foreach($users as $user)
                        <div class="user-card">
                            <img src="{{ asset('images/' . $user->image) }}" alt="">
                            <div class="user-info">
                                <h5>{{ $user->name }}</h5>
                                <p>{{ $user->phone }}</p>
                            </div>
                            <div class="btns-wrapper">
                                <a class="btn-primary" href="/user/{{ $user->id }}">Pregledaj korisnika</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection