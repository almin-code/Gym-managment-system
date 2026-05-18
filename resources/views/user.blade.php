@extends("components/header")

@if(session('success'))
<p class="success-message">{{ session('success') }}</p>
@endif

@section("content")
<section class="dashboard-section">
    <div class="container">
        <div class="user-grid">
            <div class="user-wrapper">
                <div class="user-basic-info">
                    <div class="image-control">

                        <div class="image-wrapper">
                            @if($users->image)
                            <img src="{{ asset('images/' . $users->image) }}" alt="">
                            @else
                            <img src="{{ asset('images/user.webp') }}" alt="">
                            @endif
                        </div>
                        <div class="buttons-wrapper update-delete">


                            @if($users->image)
                            <form action="/update-image/{{ $users->id }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="hidden-file-input-wrapper">
                                    <input type="file" name="image">
                                    <button class="btn-primary" type="submit">Sacuvaj</button>
                                </div>
                                <button class="btn-primary show-form">Dodaj sliku</button>
                            </form>
                            <form action="/remove-image/{{ $users->id }}" method="POST">
                                @csrf
                                @method("DELETE")
                                <button class="btn-primary danger">Obrisi sliku</button>
                            </form>
                            @else
                            <form action="/add-image/{{ $users->id }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="hidden-file-input-wrapper">
                                    <input type="file" name="image">
                                    <button class="btn-primary" type="submit">Sacuvaj</button>
                                </div>
                                <button class="btn-primary show-form">Dodaj sliku</button>

                            </form>
                            @endif
                        </div>
                        <div class="pdf-wrapper">
                            <h4>Preuzmi korisnikov pdf</h4>
                        </div>
                    </div>

                    <div class="user-info-content">
                        <div>
                            <p><b>Ime: </b>{{ $users->name }}</p>
                            <p><b>Emai: </b>{{ $users->email }}</p>
                            <p><b>Phone: </b>{{ $users->phone }}</p>
                            <p><b>Trener: </b>{{ $users->trainer }}</p>
                            <p><b>Trening plan: </b>{{ $users->training_plan }}</p>
                        </div>
                        <div>
                            <p><b>Korisnikov plan:
                                    @if(\Carbon\Carbon::parse($users->membership_plan_expires)->isPast())
                                    <span class="expired">Not Active</span>
                                    @else
                                    <span class="not_expired">Active</span>
                                    @endif
                            </p>
                            <p><b>Plan traje do: </b>{{ $users->membership_plan_expires }}</p>
                            <p><b>Korisnik registrovan: </b>{{ $users->created_at }}</p>
                        </div>

                        <div class="upgrade-plan">
                            <h4>Updateduj clanarinu korisniku</h4>
                            <form action="/update-membership/{{ $users->id }}" method="POST">
                                @csrf
                                <div>
                                    <label for="data">Produzi clanarinu</label>
                                    <input type="date" name="membership_date" id="date" value="{{ $users->membership_plan_expires }}">

                                    <button type="submit">Azuriraj clanarinu</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
            <div class="user-wrapper">
                <div class="basic-data-update">
                    <form action="/update-basic-data/{{ $users->id }}" method="POST" class="update-basic-user">
                        @csrf

                        <div>
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" value="{{ $users->name }}">
                            @error('name')
                            <p>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email">Email</label>
                            <input type="text" name="email" id="email" value="{{ $users->email }}">
                            @error("email")
                            <p>{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone">Phone</label>
                            <input type="tel" name="phone" id="phone" value="{{ $users->phone }}">
                            @error("phone")
                            <p>{{ $message }}</p>
                            @enderror
                        </div>

                        <div></div>

                        <button type="submit" class="btn-primary">Sacuvaj</button>

                    </form>
                </div>
                <div class="user-plans-wrapper">
                    <h4>Zameni trenera ili plan korisniku</h4>

                    <div class="plans-items">
                        <div class="plans-wrapper">
                            <h5>Trener</h5>
                            <form action="/new-trainer/{{ $users->id }}" method="POST">
                                @csrf
                                <select name="new-trainer" id="new-trainer">
                                    @foreach($trainers as $trainer)
                                    <option value="{{ $trainer->id }}"
                                        {{ $trainer->id == $users->trainer ? "selected" : "" }}>{{ $trainer->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-primary">Sacuvaj</button>
                            </form>
                        </div>

                        <div class="plans-wrapper">
                            <h5>Trening plan</h5>
                            <form action="/new-training-plan/{{ $users->id }}" method="POST">
                                @csrf
                                <select name="new-training-plan" id="new-training-plan">
                                    @foreach($training_plans as $training_plan)
                                    <option value="{{ $training_plan->id }}"
                                        {{ $training_plan->id == $users->training_plan ? 'selected' : "" }}>{{ $training_plan->training_plan_name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-primary">Sacuvaj</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


muha
umi

faris
semin
hura
juso
fatih
eman