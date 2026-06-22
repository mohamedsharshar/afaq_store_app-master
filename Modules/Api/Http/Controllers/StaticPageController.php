<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\StaticPage;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class StaticPageController extends Controller
{
    use ApiResponse;

    /**
     * Get About Us page content
     */
    public function getAboutUs(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $aboutUs = StaticPage::withTranslation()
                ->where('id', 1)
                ->whereNull('deleted_at')
                ->first();

            if (!$aboutUs) {
                return $this->error((object) [], __('ms_lang.Page not found'), 200);
            }
            $cleanDetails = strip_tags($aboutUs->details);
            $cleanDetails = preg_replace('/\{.*?\}/', '', $cleanDetails);
            $cleanDetails = preg_replace('/\[.*?\]/', '', $cleanDetails);
            $cleanDetails = preg_replace('/\s+/', ' ', $cleanDetails);
            $cleanDetails = trim($cleanDetails);
            return $this->success([
                'id' => $aboutUs->id,
                'name' => $aboutUs->name,
                'details' => $cleanDetails,
                'created_at' => $aboutUs->created_at,
                'updated_at' => $aboutUs->updated_at,
            ], __('ms_lang.About Us'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }
    //---------------------------------------------------------------
    public function getTermsAndConditions(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $termsAndConditions = StaticPage::withTranslation()
                ->where('id', 2)
                ->whereNull('deleted_at')
                ->first();

            if (!$termsAndConditions) {
                return $this->error((object) [], __('ms_lang.Page not found'), 200);
            }

            return $this->success([
                'id' => $termsAndConditions->id,
                'name' => $termsAndConditions->name,
                'details' => $termsAndConditions->details,
                'created_at' => $termsAndConditions->created_at,
                'updated_at' => $termsAndConditions->updated_at,
            ], __('ms_lang.Terms and Conditions'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    /**
     * Get specific static page by ID
     */
    public function getStaticPage(Request $request, $id)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $page = StaticPage::withTranslation()
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->first();

            if (!$page) {
                return $this->error((object) [], __('ms_lang.Page not found'), 200);
            }

            return $this->success([
                'id' => $page->id,
                'name' => $page->name,
                'details' => $page->details,
                'created_at' => $page->created_at,
                'updated_at' => $page->updated_at,
            ], $page->name);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    /**
     * Get all static pages
     */
    public function getAllStaticPages(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $pages = StaticPage::withTranslation()
                ->whereNull('deleted_at')
                ->orderBy('id')
                ->paginate($perPage);

            if ($pages->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No pages found'));
            }

            $formattedPages = $pages->map(function ($page) {
                return [
                    'id' => $page->id,
                    'name' => $page->name,
                    'details' => $page->details,
                    'created_at' => $page->created_at,
                    'updated_at' => $page->updated_at,
                ];
            });

            return $this->success([
                'data' => $formattedPages,
                'pagination' => [
                    'current_page' => $pages->currentPage(),
                    'last_page' => $pages->lastPage(),
                    'per_page' => $pages->perPage(),
                    'total' => $pages->total(),
                    'from' => $pages->firstItem(),
                    'to' => $pages->lastItem(),
                ]
            ], __('ms_lang.Static Pages'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    public function contactStore(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'required|string|min:10',
            ]);

            $contact = ContactUs::create([
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->phone,
                'message' => $request->message,
            ]);

            $formattedContact = [
                'id' => $contact->id,
                'name' => $contact->name,
                'email' => $contact->email,
                'mobile' => $contact->mobile,
                'message' => $contact->message,
            ];

            return $this->success([
                'data' => $formattedContact
            ], __('ms_lang.contact_submitted'));

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->error((object) [], $e->getMessage(), 422);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to save contact'), 500);
        }
    }

    public function returnPolicy(Request $request){
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $policies = StaticPage::withTranslation()
                        ->where('type', 'return_policy')
                        ->where('ord', '>=', 0)
                        ->whereNull('deleted_at')
                        ->orderBy('ord')
                        ->get();

            if ($policies->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No return policies found'));
            }

            $formattedPolicies = $policies->map(function ($policy) {
                $cleanDetails = strip_tags($policy->details);
                $cleanDetails = preg_replace('/\{.*?\}/', '', $cleanDetails);
                $cleanDetails = preg_replace('/\[.*?\]/', '', $cleanDetails);
                $cleanDetails = preg_replace('/\s+/', ' ', $cleanDetails);
                $cleanDetails = trim($cleanDetails);
                return [
                    'name' => $policy->name,
                    'details' => $cleanDetails,
                ];
            });

            return $this->success([
                'data' => $formattedPolicies,
            ], __('ms_lang.Return Policies'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch return policies'), 500);
        }
    }
}
