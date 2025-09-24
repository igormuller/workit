<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Reports\ReportCustomer;
use App\Models\TrafficCompany;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class ReportController extends Controller
{
    public function getReportBilling(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw(
                '
                    FLOOR(RAND() * 999999) as id,
                    report_customers.state as state,
                    COUNT(*) as sum_requests, 
                    SUM(rr.total_sale) as sum_billing, 
                    FORMAT(AVG(rr.total_sale),2,"pt_BR") as avg_billing'
            )
        )
            ->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->groupBy('report_customers.state')
            ->orderBy('sum_billing', 'DESC');

        if ($request->has('startDate') && $request->has('endDate')) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        return response()->json($report->get());
    }

    public function getReportBillingState(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw(
                '
                FLOOR(RAND() * 999999) as id,
                report_customers.state as state,
                SUM(rr.total_sale) as sum_billing_order,
                SUM(rr.total_sale) as sum_billing'
            )
        )
            ->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereNotNull('report_customers.state')
            ->groupBy('report_customers.state')
            ->orderBy('sum_billing', 'DESC');

        if ($request->has('startDate') && $request->has('endDate')) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        return response()->json($report->get());
    }

    public function getReportRequestState(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw(
                '
                FLOOR(RAND() * 999999) as id,
                report_customers.state as state,
                COUNT(*) as sum_requests'
            )
        )
            ->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereNotNull('report_customers.state')
            ->groupBy('report_customers.state')
            ->orderBy('sum_requests', 'DESC');


        if ($request->has('startDate') && $request->has('endDate')) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        return response()->json($report->get());
    }

    public function getReportRequestByMarketplace(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw('
                FLOOR(RAND() * 999999) as id,
                rr.type_integration,
                sum(rr.total_sale) as billing,
                count(*) as total_sales,
                FORMAT((sum(rr.total_sale)/count(*)),2,"pt_BR") as average_ticket    
            ')
        )
            ->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->groupBy('rr.type_integration')
            ->orderBy('billing', 'DESC');

        if ($request->has('startDate') && $request->has('endDate')) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        return response()->json($report->get());
    }

    public function getReportRequestByProductCategory(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw('
                FLOOR(RAND() * 999999) as id,
                categories.description,
                sum((rri.value_unity - rri.discount_item) * quantity) as billing,
                count(*) as total_sales,
                FORMAT((sum((rri.value_unity - rri.discount_item ) * quantity)/count(*)),2,"pt_BR") as average_ticket    
            ')
        )
            ->leftJoin('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->leftJoin('report_request_items as rri', 'rr.id', '=', 'rri.report_request_id')
            ->leftJoin('products_report as pr', 'pr.id', '=', 'rri.products_report_id')
            ->leftJoin('product_categories as categories', 'categories.id', '=', 'pr.category_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->groupBy('categories.description')
            ->orderBy('billing', 'desc');



        if ($request->has('startDate') && $request->has('endDate')) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereIn('pr.brand', $brands);
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereIn('categories.description', $categories);
        }
        return response()->json($report->get());
    }


    public function getSalesCard(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw('
                COUNT(*) as total_sales_card
            ')
        )
            ->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id);

        if ($request->has('startDate') && $request->has('endDate') && $request->startDate != $request->endDate) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        } else {
            $report->whereBetween('date', [date("Y-m-01"), date("Y-m-t")]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        $report = $report->groupBy('rr.id');

        return response()->json(['total_sales_card' => $report->get()->count()]);
    }

    public function getBillingCard(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw('
                rr.total_sale as billing
            ')
        )
            ->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id);

        if ($request->has('startDate') && $request->has('endDate') && $request->startDate != $request->endDate) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        } else {
            $report->whereBetween('date', [date("Y-m-01"), date("Y-m-t")]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        $billing = $report->get()->sum('billing');
        return response()->json(['billing' => number_format($billing, 2, ',', '.')]);
    }

    public function getAverageTicketCard(Request $request)
    {
        $report = ReportCustomer::select(
            DB::raw('
                rr.total_sale as average_ticket
            ')
        )
            ->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id);

        if ($request->has('startDate') && $request->has('endDate') && $request->startDate != $request->endDate) {
            $report->whereBetween('date', [$request->startDate, $request->endDate]);
        } else {
            $report->whereBetween('date', [date("Y-m-01"), date("Y-m-t")]);
        }

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        $avarage = $report->get()->avg('average_ticket');
        return response()->json(['average_ticket' => number_format($avarage, 2,',', '')]);
    }


    public function getLastTwoYearsMonthlySales(Request $request)
    {
        $today = date("Y-m-d");
        $year = date("Y") . "-01-01";
        $months = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];

        $lastYear = date("Y") - 1 . "-01-01";
        $lastDayOfLastYear = date("Y") - 1 . "-12-31";

        $lastYearReport = ReportCustomer::select(
            DB::raw('
            DATE_FORMAT(rr.date, "%m") as month,
            sum(rr.total_sale) as sum_requests
            ')
        )->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereBetween('date', [$lastYear, $lastDayOfLastYear])
            ->groupBy('month')
            ->orderByRaw('month');

        $report = ReportCustomer::select(
            DB::raw('
                    DATE_FORMAT(rr.date, "%m") as month,
                    sum(rr.total_sale) as sum_requests
                ')
        )->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereBetween('date', [$year, $today])
            ->groupBy('month')
            ->orderByRaw('month');

        if ($request->has('situation')) {
            $report->where('rr.situation', $request->situation);
            $lastYearReport->where('rr.situation', $request->situation);
        }

        if ($request->has('state') && $request->state != 'None' && $request->state != null) {
            $states =  explode(',', $request->state);
            $report->whereIn('report_customers.state', $states);
            $lastYearReport->whereIn('report_customers.state', $states);
        }

        if ($request->has('marketplace') && $request->marketplace != 'None' && $request->marketplace != null) {
            $marketplaces =  explode(',', $request->marketplace);
            $report->whereIn('rr.type_integration', $marketplaces);
            $lastYearReport->whereIn('rr.type_integration', $marketplaces);
        }

        if ($request->has('productBrand') && $request->productBrand != null && $request->productBrand != 'None') {
            $brands =  explode(',', $request->productBrand);
            $report->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
            $lastYearReport->whereHas('report_request.report_request_items', function ($query) use ($brands) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->whereIn('brand', $brands);
            });
        }

        if ($request->has('productCategory') && $request->productCategory != null && $request->productCategory != 'None') {
            $categories =  explode(',', $request->productCategory);
            $report->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
            $lastYearReport->whereHas('report_request.report_request_items', function ($query) use ($categories) {
                $query->join('products_report as pr', 'pr.id', '=', 'report_request_items.products_report_id')
                    ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
                    ->whereIn('categories.description', $categories);
            });
        }

        $currentYearResults = $report->get();
        $lastYearResults = $lastYearReport->get();

        $lastYearData = [];
        $currentYearData = [];

        foreach ($months as $index => $month) {
            $temp = $lastYearResults->where('month', $month);
            if ($temp->isEmpty()) {
                $lastYearData[$index] = 0;
            } else {
                $lastYearData[$index] = floatval($temp->first()->sum_requests);
            }

            $temp = $currentYearResults->where('month', $month);
            if ($temp->isEmpty()) {
                $currentYearData[$index] = 0;
            } else {
                $currentYearData[$index] = floatval($temp->first()->sum_requests);
            }
        }

        return ["months" => Arr::flatten($months), "current_year_billing_per_month" => $currentYearData, "last_year_billing_per_month" => $lastYearData];
    }

    public function getLastSearch()
    {
        $traffic = TrafficCompany::where('company_id', Auth::user()->companies->first()->id)->where('task', 'request')->first();
        $traffic->last_search_front = Carbon::parse($traffic->last_search_at)->format('d/m/Y H:i:s');
        return response()->json($traffic);
    }

    public function getOptionsSituations()
    {
        $options = ReportCustomer::select(
            'situation as value',
            'situation as description'
        )->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereNotNull('situation')
            ->groupBy('rr.situation');

        return response()->json($options->get());
    }

    public function getMarketplacesOptions()
    {
        $options = ReportCustomer::select(
            'type_integration as marketplace'
        )->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereNotNull('type_integration')
            ->groupBy('rr.type_integration');

        return response()->json($options->get());
    }

    public function getProductBrandOptions()
    {
        $options = ReportCustomer::select(
            'pr.brand as brand'
        )->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->join('report_request_items as rri', 'rr.id', '=', 'rri.report_request_id')
            ->join('products_report as pr', 'pr.id', '=', 'rri.products_report_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereNotNull('pr.brand')
            ->groupBy('pr.brand');

        return response()->json($options->get());
    }

    public function getProductCategoriesOptions()
    {
        $options = ReportCustomer::select(
            'categories.description as category'
        )->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->join('report_request_items as rri', 'rr.id', '=', 'rri.report_request_id')
            ->join('products_report as pr', 'pr.id', '=', 'rri.products_report_id')
            ->join('product_categories as categories', 'categories.id', '=', 'pr.category_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereNotNull('categories.description')
            ->groupBy('categories.description');

        return response()->json($options->get());
    }

    public function getOptionsStates()
    {
        $options = ReportCustomer::select(
            DB::raw(
                "report_customers.state as value,
                (CASE 
                    WHEN report_customers.state = 'AC' THEN 'AC - Acre'
                    WHEN report_customers.state = 'AL' THEN 'AL - Alagoas'
                    WHEN report_customers.state = 'AP' THEN 'AP - Amapá'
                    WHEN report_customers.state = 'AM' THEN 'AM - Amazonas'
                    WHEN report_customers.state = 'BA' THEN 'BA - Bahia'
                    WHEN report_customers.state = 'CE' THEN 'CE - Ceará'
                    WHEN report_customers.state = 'DF' THEN 'DF - Distrito Federal'
                    WHEN report_customers.state = 'ES' THEN 'ES - Espirito Santo'
                    WHEN report_customers.state = 'GO' THEN 'GO - Goiás'
                    WHEN report_customers.state = 'MA' THEN 'MA - Maranhão'
                    WHEN report_customers.state = 'MT' THEN 'MT - Mato Grosso'
                    WHEN report_customers.state = 'MS' THEN 'MS - Mato Grosso do Sul'
                    WHEN report_customers.state = 'MG' THEN 'MG - Minas Gerais'
                    WHEN report_customers.state = 'PA' THEN 'PA - Pará'
                    WHEN report_customers.state = 'PB' THEN 'PB - Paraíba'
                    WHEN report_customers.state = 'PR' THEN 'PR - Paraná'
                    WHEN report_customers.state = 'PE' THEN 'PE - Pernambuco'
                    WHEN report_customers.state = 'PI' THEN 'PI - Piauí'
                    WHEN report_customers.state = 'RJ' THEN 'RJ - Rio de Janeiro'
                    WHEN report_customers.state = 'RN' THEN 'RN - Rio Grande do Norte'
                    WHEN report_customers.state = 'RS' THEN 'RS - Rio Grande do Sul'
                    WHEN report_customers.state = 'RO' THEN 'RO - Rondônia'
                    WHEN report_customers.state = 'RR' THEN 'RR - Roraima'
                    WHEN report_customers.state = 'SC' THEN 'SC - Santa Catarina'
                    WHEN report_customers.state = 'SP' THEN 'SP - São Paulo'
                    WHEN report_customers.state = 'SE' THEN 'SE - Sergipe'
                    WHEN report_customers.state = 'TO' THEN 'TO - Tocantins'
                END) as description"
            )
        )->join('report_requests as rr', 'report_customers.id', '=', 'rr.report_customer_id')
            ->where('rr.company_id', Auth::user()->companies->first()->id)
            ->whereNotNull('report_customers.state')
            ->groupBy('report_customers.state');

        return response()->json($options->get());
    }
}
