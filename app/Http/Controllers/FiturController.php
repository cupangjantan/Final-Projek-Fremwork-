<?php
 
namespace App\Http\Controllers;
 
class FiturController extends Controller
{
    public const SLUGS = ['jadwal', 'tugas', 'pengingat', 'agenda', 'bentrok', 'dashboard'];
 
    public function show(string $slug)
    {
        abort_unless(in_array($slug, self::SLUGS, true), 404);
 
        return view('fitur', ['slug' => $slug]);
    }
}
