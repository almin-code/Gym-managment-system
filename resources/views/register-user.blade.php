@extends('components/header')

<div class="dashboard-section">
    <div class="container">
        <div class="register-user-grid">
            <div>
                <div class="form-wrapper">
                    <form action="/register-user" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="basic-info-grid">
                            <div>
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}">
                                @error('name')
                                <p>{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email">Email</label>
                                <input type="text" name="email" id="email" value="{{ old('email') }}">
                                @error("email")
                                <p>{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone">Phone</label>
                                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}">
                                @error("phone")
                                <p>{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password">Password</label>
                                <input type="password" name="password" id="password">
                                @error("password")
                                <p>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="file" class="file-label">User image
                                <div class="file-zone">
                                    <input type="file" name="image" id="file">
                                    <img src="{{ asset('images/folder.png') }}" alt="">
                                </div>
                                @error("image")
                                <p>{{ $message }}</p>
                                @enderror
                            </label>
                        </div>

                        <div class="basic-info-grid">
                            <div>
                                <label for="trainer">Trainer</label>
                                <select name="trainer" id="trainer">
                                    <option value="">Select Trainer</option>
                                    @foreach($trainers as $trainer)
                                    <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                                    @endforeach
                                </select>
                                @error("trainer")
                                <p>{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="training_plan">Training plan</label>
                                <select name="training_plan" id="training_plan">
                                    <option value="">Training plan</option>
                                    @foreach($training_plans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->training_plan_name }}</option>
                                    @endforeach
                                </select>
                                @error("training_plan")
                                <p>{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="membership_plan_expires">Membership expire</label>
                            <input type="date" name="membership_plan_expires" id="membership_plan_expires">
                            @error("membership_plan_expires")
                            <p>{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <button type="submit" class="btn-primary">Regsiter user</button>
                        </div>

                    </form>
                </div>
            </div>
            <div>
                <div class="image-wrapper">
                    <img src="{{ asset('images/training.jpg') }}" alt="">
                </div>
            </div>
        </div>
    </div>
</div>