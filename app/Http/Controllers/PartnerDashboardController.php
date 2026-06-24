<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner; 
use Illuminate\Support\Facades\Hash;

class PartnerDashboardController extends Controller
{
    /**
     * Afficher la page d'authentification / inscription des partenaires
     */
    public function index()
    {
        return view('partner.auth');
    }

    /**
     * Enregistrer un nouveau partenaire
     */
    public function register(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:partners,email',
            'phone' => 'required|string',
            'city' => 'required|string',
            'type' => 'required|string',
            'address' => 'nullable|string', 
        ]);

        // Génération d'un code d'activation aléatoire de 6 caractères
        $generatedCode = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

        // Création du partenaire dans la base de données
        Partner::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'type' => $request->type,
            'address' => $request->address ?? 'Non spécifiée', 
            'activation_code' => $generatedCode, 
            'is_active' => false, 
            'is_24h' => false,
        ]);

        // Gestion de la réponse selon la langue actuelle du site
        if (app()->getLocale() == 'ar') {
            $message = '✨ تم تسجيل المؤسسة ديالك بنجاح! كود التفعيل الخاص بك هو: [' . $generatedCode . ']. يرجى إدخاله لتفعيل الحساب.';
        } else {
            $message = '✨ Votre établissement a été enregistré avec succès ! Votre code d\'activation est : [' . $generatedCode . ']. Veuillez le saisir pour activer votre compte.';
        }

        return back()->with('success', $message);
    }

    /**
     * Activer le compte du partenaire via le code d'activation
     */
    public function updateGuard(Request $request)
    {
        // Validation des champs d'activation
        $request->validate([
            'email' => 'required|email',
            'activation_code' => 'required|string',
            'is_24h' => 'nullable'
        ]);

        // Recherche du partenaire par son email
        $partner = Partner::where('email', $request->email)->first();

        // Si le partenaire n'existe pas
        if (!$partner) {
            $errorMsg = app()->getLocale() == 'ar' ? 'هاد البريد الإلكتروني ما كاينش!' : 'Cet e-mail n\'existe pas !';
            return back()->with('error', $errorMsg);
        }

        // Vérification de la validité du code d'activation
        if ($partner->activation_code !== $request->activation_code) {
            $errorMsg = app()->getLocale() == 'ar' ? 'الكود اللي دخلتي غااالط! اتصل بالإدارة.' : 'Code incorrect ! Veuillez contacter l\'administration.';
            return back()->with('error', $errorMsg);
        }

        // Activation du compte et mise à jour de la disponibilité 24/24
        $partner->is_active = true;
        $partner->is_24h = $request->has('is_24h') ? true : false;
        $partner->save();

        // Message de succès multilingue
        $successMsg = app()->getLocale() == 'ar' 
            ? 'ناااضي! تم تفعيل حسابك وتحديث أوقات العمل بنجاح.' 
            : 'Super ! Votre compte a été activé et vos horaires mis à jour avec succès.';

        return back()->with('success', $successMsg);
    }
}