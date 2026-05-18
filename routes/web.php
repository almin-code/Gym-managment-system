<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Training_plan;
use App\Models\Trainer;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::post("/", function (Request $request) {
    $validated = $request->validate([
        "email" => "required|email",
        "password" => "required"
    ]);

    if (Auth::attempt($validated)) {
        $request->session()->regenerate();

        return redirect()->intended('dashboard');
    };

    return back()->withErrors([
        "email" => "Invalid email or password"
    ])->withInput($request->only("email"));
})->middleware("guest");

Route::get("/login", function () {
    return view("welcome");
})->name("login")->middleware("guest");


Route::get("/dashboard", function () {
    $trainers = Trainer::all();
    $users = User::where("role", "user")->get();

    return view("dashboard", compact(["trainers", "users"]));
})->middleware("auth");

Route::post("/dashboard", function (Request $request) {
    $validated = $request->validate([
        "name" => "required",
        "email" => "required|email",
        "phone" => "required",
        "image" => "required|image"
    ]);

    $imageName = time() . "." . $request->image->extension();
    $request->image->move(public_path("images"), $imageName);

    Trainer::create([
        "name" => $validated["name"],
        "email" => $validated["email"],
        "phone" => $validated["phone"],
        "image" => $imageName
    ]);

    return redirect()->back()->with("success", "Trainer added successfully");
});

Route::delete("/trainers/{id}", function ($id) {
    $trainer = Trainer::findOrFail($id);
    $trainer->delete();

    return redirect()->back()->with("success", "Trener je uspesno obrisan");
})->name("trainers.destroy");



Route::get("/register-user", function () {
    $training_plans = Training_plan::all();
    $trainers = Trainer::all();

    return view("register-user", compact(["training_plans", "trainers"]));
})->middleware("auth");

Route::post("/register-user", function (Request $request) {
    $validated = $request->validate([
        "name" => "required",
        "email" => "required|email|unique:users,email",
        "phone" => "required",
        "password" => "required",
        "image" => "required|image|mimes:jpg,jpeg,png,webp|max:2048",
        "trainer" => "required",
        "training_plan" => "required",
        "membership_plan_expires" => "required|Date"
    ]);

    $imageName = time() . "." . $request->image->extension();
    $request->image->move(public_path("images"), $imageName);

    User::create([
        "name" => $validated["name"],
        "email" => $validated["email"],
        "phone" => $validated["phone"],
        "password" => bcrypt($validated["password"]),
        "image" => $imageName,
        "trainer" => $validated["trainer"],
        "training_plan" => $validated["training_plan"],
        "membership_plan_expires" => $validated["membership_plan_expires"]
    ]);

    return redirect("/dashboard")->with("success", "Korisnik je uspesno registrovan");
});


Route::get("/user/{id}", function ($id) {

    $users = User::findOrFail($id);
    $trainers = Trainer::all();
    $training_plans = Training_plan::all();

    return view("user", compact(["users", "trainers", "training_plans"]));
});


Route::delete("/remove-image/{id}", function ($id) {
    $user = User::findOrFail($id);

    if ($user->image) {
        $image_path = public_path($user->image);

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        $user->image = null;
        $user->save();

        return redirect("/user/" . $id)->with("success", "Slika korisnika je uspesno obrisana");
    }
});


Route::post("/add-image/{id}", function (Request $request, $id) {

    $user = User::findOrFail($id);

    $validated = $request->validate([
        "image" => "required|image|mimes:jpg,jpeg,png,webp|max:2048",
    ]);


    if ($request->hasFile("image")) {
        $imageName = time() . "." . $request->image->extension();
        $request->image->move(public_path("images"), $imageName);

        $user->image = $imageName;
    }

    $user->save();

    return back()->with("success", "Slika je uspesno dodata");
});


Route::post("/update-image/{id}", function (Request $request, $id) {

    $user = User::findOrFail($id);

    $request->validate([
        "image" => "required|image|mimes:jpg,jpeg,png,webp|max:2048"
    ]);

    if ($request->hasFile("image")) {

        if ($user->image && file_exists(public_path($user->image))) {
            unlink(public_path($user->image));
        }

        $imageName = time() . "." . $request->image->extension();
        $request->image->move(public_path("images"), $imageName);

        $user->image =  $imageName;
    }

    $user->save();

    return back()->with("success", "Slika je uspesno updatetovana");
});


Route::post("/update-basic-data/{id}", function (Request $request, $id) {

    $user = User::findOrFail($id);

    $validated = $request->validate([
        "name" => "required|min:3|max:20",
        "email" => "required|email|unique:users,email," . $id,
        "phone" => "required",
    ]);

    $user->update($validated);

    return back()->with("success", "Podaci su uspesno updateovani");
});

Route::POST("/new-trainer/{id}", function (Request $request, $id) {
    $user = User::findOrFail($id);

    $validated = $request->validate([
        "new-trainer" => "required",
    ]);

    $user->trainer = $validated["new-trainer"];
    $user->save();

    return back()->with("success", "Trener je usepsno updateovan");
});


Route::post("/new-training-plan/{id}", function (Request $request, $id) {
    $user = User::findOrFail($id);

    $validated = $request->validate([
        "new-training-plan" => "required"
    ]);

    $user->training_plan = $validated["new-training-plan"];
    $user->save();

    return back()->with("success", "Trening plan je uspesno azuriran");
});


Route::post("/update-membership/{id}", function (Request $request, $id) {
    $user = User::findOrFail($id);

    $validated = $request->validate([
        "membership_date" => "required"
    ]);

    $user->membership_plan_expires = $validated["membership_date"];
    $user->save();

    return back()->with("success", "Clanarina je uspesno azurirana");
});
