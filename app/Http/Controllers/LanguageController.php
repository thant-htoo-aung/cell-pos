<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switchLocale(Request $request, $locale) 
    {
        $validLocales = ['en', 'th', 'my', 'ja'];
        
        if(!in_array($locale, $validLocales)) {
            return redirect()->back()->with('error', __('Invalid language selection'));
        }
        
        if(!$request->user()) {
            return redirect()->back()->with('error', __('Not authenticated'));
        }
        
        $updated = User::where('id', $request->user()->id)
                     ->update([
                         'locale' => $locale,
                         'updated_at' => now()
                     ]);
        
        if(!$updated) {
            return redirect()->back()
                   ->with('error', __('Failed to update language'));
        }
        
        return redirect()->back()
               ->with('status', __('Language changed successfully'));
    }
}
