<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\CategorieController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\cataloguecontroller;



use Illuminate\Support\Facades\Route;
require __DIR__.'/auth.php';



Route::get('/acceuil', [AccueilController::class, 'index'])
            ->name('acceuil');

Route::get('/', [AccueilController::class, 'index'])->name('acceuil');

Route::get('/connexion', [AuthenticatedSessionController::class, 'create'])
            ->name('login');


Route::post('/connexion', [AuthenticatedSessionController::class, 'store']);

Route::post('/deconnexion', [AuthenticatedSessionController::class, 'destroy'])
            ->name('logout');

Route::get('/inscription', [RegisteredUserController::class, 'create'])
            ->name('register');

Route::post('/inscription', [RegisteredUserController::class, 'store']);





Route::get('/catalogue', [cataloguecontroller::class, 'index'])->name('catalogue.index');






use App\Http\Controllers\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PaymentController;

Route::middleware('auth')->group(function(){


Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::post('/panier/ajouter/{id}', [PanierController::class, 'ajouter'])->name('panier.ajouter');
Route::put('/panier/update/{id}', [PanierController::class, 'update'])->name('panier.update');
Route::delete('/panier/supprimer/{id}', [PanierController::class, 'supprimer'])->name('panier.supprimer');


  Route::get('/commandes', [CommandeController::class, 'index'])->name('commandes.index');

Route::get('/list-commandes', [CommandeController::class, 'list']);


    Route::post('/commandes', [CommandeController::class, 'store'])->name('commandes.store');
    Route::get('/s', [CommandeController::class, 'listCommandes'])->name('commandes.list');
    
    // Route::get('/checkout/{id}', [PaymentController::class, 'checkoute'])->name('payments.checkout');
    // Route::get('/success/{id}', [PaymentController::class, 'success'])->name('payments.success');
    // Route::get('/cancel/{id}', [PaymentController::class, 'cancel'])->name('payments.cancel');

Route::get('/payments/checkout/{commande}', [PaymentController::class, 'checkout'])->name('payments.checkout');
Route::post('/payments/pay/{commande}', [PaymentController::class, 'pay'])->name('payments.pay');
Route::get('/payments/success/{commande}', [PaymentController::class, 'success'])->name('payments.success');
Route::get('/payments/cancel/{commande}', [PaymentController::class, 'cancel'])->name('payments.cancel');

});


Route::middleware(['auth', 'administrateur'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');

    Route::get('/categories/create', [CategorieController::class, 'create'])->name('categories.create');

    Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');

    Route::get('/categories/{categorie}/edit', [CategorieController::class, 'edit'])->name('categories.edit');

    Route::put('/categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');

    Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');

    Route::resource('produits', ProduitController::class);

});




use App\Http\Controllers\AdminController;
use App\Http\Controllers\UtilisateursController;
use App\Http\Controllers\Admin\AdministrateurController;





Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/index', [AdminController::class, 'dashboard'])->name('dashboard');

    // Produits CRUD
    Route::resource('produits', ProduitController::class);

    // Commandes (Orders)
    Route::resource('commandes', AdministrateurController::class);

    // Utilisateurs (Users)
    Route::resource('utilisateurs', UtilisateursController::class)->only(['index', 'show', 'destroy']);
});
