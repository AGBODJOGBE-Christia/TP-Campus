<?php
namespace App\Http\Controllers;
//use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreSalleRequest;
use App\Models\Salle;

class SalleController extends Controller
{
    public function close(StoreSalleRequest $request)
    {
        Salle::create($request->validated());

        return redirect('/');
    }

    
}

    

