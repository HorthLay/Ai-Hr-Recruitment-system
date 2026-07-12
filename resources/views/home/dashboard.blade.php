@extends('home.layouts.app')

@section('title', 'RecruitAI | Dashboard')
@section('page_title', 'Dashboard')
@section('page_description', 'Predictive analytics and talent intelligence.')

@section('header_actions')
<button class="px-4 py-2 bg-surface text-on-surface border border-outline-variant rounded-lg font-label-md text-label-md font-bold hover:bg-surface-container-low active:scale-95 transition-all shadow-sm">Export Report</button>
@endsection

@section('content')
<!-- Top Metric Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mb-stack-lg animate-on-scroll stagger">
    <div class="bg-surface p-6 rounded-2xl border border-outline-variant shadow-sm relative overflow-hidden hover:-translate-y-1 transition-transform">
        <div class="absolute top-0 right-0 p-4 bg-primary/5 rounded-bl-3xl text-primary">
            <span class="material-symbols-outlined">auto_awesome</span>
        </div>
        <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-2">Predictive Success</p>
        <h3 class="font-headline-xl text-primary">89%</h3>
        <p class="text-xs text-on-surface-variant mt-2 flex items-center gap-1 text-emerald-600">
            <span class="material-symbols-outlined text-[14px]">trending_up</span>
            +2.4% vs last quarter
        </p>
    </div>
    
    <div class="bg-surface p-6 rounded-2xl border border-outline-variant shadow-sm relative overflow-hidden hover:-translate-y-1 transition-transform">
        <div class="absolute top-0 right-0 p-4 bg-error/5 rounded-bl-3xl text-error">
            <span class="material-symbols-outlined">warning</span>
        </div>
        <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-2">Bias Alert Risk</p>
        <h3 class="font-headline-xl text-on-surface">Low</h3>
        <p class="text-xs text-on-surface-variant mt-2 flex items-center gap-1 text-emerald-600">
            <span class="material-symbols-outlined text-[14px]">check_circle</span>
            All demographics balanced
        </p>
    </div>
    
    <div class="bg-surface p-6 rounded-2xl border border-outline-variant shadow-sm relative overflow-hidden hover:-translate-y-1 transition-transform">
        <div class="absolute top-0 right-0 p-4 bg-primary/5 rounded-bl-3xl text-primary">
            <span class="material-symbols-outlined">timer</span>
        </div>
        <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-2">Est. Time to Hire</p>
        <h3 class="font-headline-xl text-on-surface">14d</h3>
        <p class="text-xs text-on-surface-variant mt-2 flex items-center gap-1 text-emerald-600">
            <span class="material-symbols-outlined text-[14px]">trending_down</span>
            4 days faster than industry
        </p>
    </div>
    
    <div class="bg-surface p-6 rounded-2xl border border-outline-variant shadow-sm relative overflow-hidden hover:-translate-y-1 transition-transform">
        <div class="absolute top-0 right-0 p-4 bg-primary/5 rounded-bl-3xl text-primary">
            <span class="material-symbols-outlined">model_training</span>
        </div>
        <p class="font-label-md text-on-surface-variant uppercase tracking-wider mb-2">AI Screenings</p>
        <h3 class="font-headline-xl text-on-surface">1.2k</h3>
        <p class="text-xs text-on-surface-variant mt-2 flex items-center gap-1">
            In the last 30 days
        </p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter animate-on-scroll stagger">
    <!-- Hiring Funnel Chart (CSS Mock) -->
    <div class="col-span-1 lg:col-span-2 bg-surface p-6 rounded-2xl border border-outline-variant shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-headline-md text-headline-md text-on-surface">Hiring Funnel Velocity</h3>
            <div class="flex items-center gap-2 text-xs">
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-primary inline-block"></span> Engineers</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-secondary-container inline-block"></span> Designers</span>
            </div>
        </div>
        
        <div class="h-64 flex items-end gap-4 mt-8 pb-2 border-b border-outline-variant/30">
            <!-- Bar Group 1 -->
            <div class="flex-1 flex flex-col justify-end items-center gap-2 group cursor-pointer relative">
                <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-inverse-surface text-inverse-on-surface text-xs py-1 px-2 rounded font-bold pointer-events-none z-10">420 Apps</div>
                <div class="w-full flex justify-center gap-1 items-end h-full">
                    <div class="w-1/3 bg-primary rounded-t-sm chart-bar" style="height: 100%;"></div>
                    <div class="w-1/3 bg-secondary-container rounded-t-sm chart-bar" style="height: 80%;"></div>
                </div>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase mt-2">Applied</span>
            </div>
            <!-- Bar Group 2 -->
            <div class="flex-1 flex flex-col justify-end items-center gap-2 group cursor-pointer relative">
                <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-inverse-surface text-inverse-on-surface text-xs py-1 px-2 rounded font-bold pointer-events-none z-10">150 Screens</div>
                <div class="w-full flex justify-center gap-1 items-end h-full">
                    <div class="w-1/3 bg-primary rounded-t-sm chart-bar" style="height: 60%;"></div>
                    <div class="w-1/3 bg-secondary-container rounded-t-sm chart-bar" style="height: 45%;"></div>
                </div>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase mt-2">Screening</span>
            </div>
            <!-- Bar Group 3 -->
            <div class="flex-1 flex flex-col justify-end items-center gap-2 group cursor-pointer relative">
                <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-inverse-surface text-inverse-on-surface text-xs py-1 px-2 rounded font-bold pointer-events-none z-10">45 Interviews</div>
                <div class="w-full flex justify-center gap-1 items-end h-full">
                    <div class="w-1/3 bg-primary rounded-t-sm chart-bar" style="height: 30%;"></div>
                    <div class="w-1/3 bg-secondary-container rounded-t-sm chart-bar" style="height: 25%;"></div>
                </div>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase mt-2">Interview</span>
            </div>
            <!-- Bar Group 4 -->
            <div class="flex-1 flex flex-col justify-end items-center gap-2 group cursor-pointer relative">
                <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-inverse-surface text-inverse-on-surface text-xs py-1 px-2 rounded font-bold pointer-events-none z-10">12 Offers</div>
                <div class="w-full flex justify-center gap-1 items-end h-full">
                    <div class="w-1/3 bg-primary rounded-t-sm chart-bar" style="height: 10%;"></div>
                    <div class="w-1/3 bg-secondary-container rounded-t-sm chart-bar" style="height: 8%;"></div>
                </div>
                <span class="text-[10px] font-bold text-on-surface-variant uppercase mt-2">Offered</span>
            </div>
        </div>
    </div>
    
    <!-- Skill Demand Forecasting -->
    <div class="col-span-1 bg-surface p-6 rounded-2xl border border-outline-variant shadow-sm flex flex-col">
        <h3 class="font-headline-md text-headline-md text-on-surface mb-6">Skill Forecasting</h3>
        <div class="space-y-6 flex-1">
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-sm text-on-surface">React / Next.js</span>
                    <span class="text-xs font-bold text-primary">High Demand</span>
                </div>
                <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                    <div class="bg-primary h-full rounded-full chart-bar" style="width: 90%;"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-sm text-on-surface">Python / PyTorch</span>
                    <span class="text-xs font-bold text-primary">Rising rapidly</span>
                </div>
                <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                    <div class="bg-primary h-full rounded-full chart-bar" style="width: 75%;"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-sm text-on-surface">Cloud Architecture</span>
                    <span class="text-xs font-bold text-on-surface-variant">Stable</span>
                </div>
                <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                    <div class="bg-secondary-container h-full rounded-full chart-bar" style="width: 60%;"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-sm text-on-surface">Ruby on Rails</span>
                    <span class="text-xs font-bold text-error">Declining</span>
                </div>
                <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                    <div class="bg-surface-container-highest h-full rounded-full chart-bar" style="width: 25%;"></div>
                </div>
            </div>
        </div>
        <div class="mt-6 p-4 bg-primary/5 rounded-xl border border-primary/20 text-sm text-primary animate-pulse-soft">
            <span class="material-symbols-outlined align-middle mr-1 text-[18px]">lightbulb</span>
            <strong>AI Recommendation:</strong> Consider opening PyTorch roles 30 days earlier than planned due to rising market scarcity.
        </div>
    </div>
</div>
@endsection
