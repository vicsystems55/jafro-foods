<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\OpenGraph;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //
    public function index(){

        SEOTools::setTitle('Jafro Foods | UK African Snack Manufacturer & Wholesale Supplier');
        SEOTools::setDescription("Jafro Foods manufactures authentic African chin-chin in the UK for wholesalers, retailers, distributors and selected export markets.");
        // SEOTools::opengraph()->setUrl('http://current.url.com');
        // SEOTools::setCanonical('https://codecasts.com.br/lesson');
        // SEOTools::opengraph()->addProperty('type', 'articles');
        // SEOTools::twitter()->setSite('@LuizVinicius73');
        SEOTools::jsonLd()->addImage(asset('assets/images/hero/hero-2.png'));

        OpenGraph::addImage(asset('assets/images/hero/hero-2.png'), ['height' => 650, 'width' => 650]);



        return view('index');

    }

    public function about_us(){
        SEOTools::setTitle('About Jafro Foods | UK African Snack Manufacturer');
        SEOTools::setDescription('Discover Jafro Foods, its UK manufacturing footprint, wholesale model and commitment to authentic African snacks.');
        return view('about_us');

    }

    public function contact_us(){
        SEOTools::setTitle('Trade Enquiries | Jafro Foods');
        SEOTools::setDescription('Contact Jafro Foods about wholesale, distribution, export and product enquiries.');
        return view('contact_us');

    }

    public function our_products(){
        SEOTools::setTitle('Jafro Chin-Chin Products | Wholesale African Snacks');
        SEOTools::setDescription('Explore Jafro Foods original, coconut and demand-led chin-chin products for wholesale and distribution.');
        $products = Product::query()->where('is_active', true)->orderBy('sort_order')->get();
        return view('our_products', compact('products'));

    }

    public function wholesale()
    {
        SEOTools::setTitle('Wholesale African Snacks | Jafro Foods UK');
        SEOTools::setDescription('Wholesale chin-chin supply for retailers, distributors, foodservice buyers and selected export enquiries.');
        return view('wholesale');
    }

    public function quality()
    {
        SEOTools::setTitle('Quality & Product Information | Jafro Foods');
        SEOTools::setDescription('Learn how Jafro Foods approaches product information, batch records, packaging, allergens and traceability.');
        return view('quality');
    }

    public function how_we_work()
    {
        SEOTools::setTitle('How We Work | Jafro Foods Trade Supply');
        SEOTools::setDescription('See the Jafro Foods trade journey from enquiry and planning through production, dispatch and follow-up.');
        return view('how_we_work');
    }
}
