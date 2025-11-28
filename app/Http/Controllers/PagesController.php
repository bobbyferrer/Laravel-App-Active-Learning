<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
   /**
 * Display the welcome page and track visits using sessions
 * Enhanced version with flash message support
 * 
 * @return \Illuminate\View\View
 */
public function welcome()
{
    // Get current visits count from session, default to 0 if not set
    $currentVisits = session()->get('visits', 0);
    
    // Increment the counter
    $newVisitCount = $currentVisits + 1;
    
    // Store the updated count back to session
    session()->put('visits', $newVisitCount);
    
    // Get the final count to pass to view
    $visits = session()->get('visits');
    
    // Additional session data you can demonstrate to your class:
    
    // Store timestamp of last visit
    session()->put('last_visit', now()->format('Y-m-d H:i:s'));
    
    // Store user agent for tracking
    session()->put('user_agent', request()->userAgent());
    
    // Example of working with arrays in session
    $visitHistory = session()->get('visit_history', []);
    $visitHistory[] = now()->format('H:i:s');
    // Keep only last 10 visits
    if (count($visitHistory) > 10) {
        array_shift($visitHistory);
    }
    session()->put('visit_history', $visitHistory);
    
    // Pass all data to view
    return view('welcome', [
        'visits' => $visits,
        'lastVisit' => session()->get('last_visit'),
        'visitHistory' => session()->get('visit_history', [])
    ]);
}

}
