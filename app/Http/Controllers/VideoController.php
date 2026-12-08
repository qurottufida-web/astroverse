namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        // Ambil daftar file dari folder public/videos
        $videoFiles = glob(public_path('media/*.mp4'));
        
        $videos = collect($videoFiles)->map(function ($path, $index) {
            $filename = basename($path);
            
            // Tentukan kategori sederhana berdasarkan nama file
            $category = 'space';
            if (str_contains(strtolower($filename), 'planet')) $category = 'planet';
            if (str_contains(strtolower($filename), 'apollo') || str_contains(strtolower($filename), 'moon')) $category = 'moon';
            if (str_contains(strtolower($filename), 'kids') || str_contains(strtolower($filename), 'mengenal')) $category = 'education';

            return (object) [
                'id' => $index + 1,
                'title' => pathinfo($filename, PATHINFO_FILENAME),
                'video_path' => 'videos/' . $filename,
                'category' => $category,
                'duration' => '02:30',
                'views' => rand(100, 5000)
            ];
        });

        return view('reels', compact('videos')); // Sesuaikan 'reels' dengan nama file blade kamu (contoh: reels.blade.php)
    }
}