@extends('research_cafe.layouts.master')
@push('title') My Community Details @endpush
@push('css')
<style>
    .community .research_freelance, .community .research_intern {
        padding: 1rem;
        border-radius: 0.375rem;
        background: #17a2b81a;
        min-height: 9rem;
        background: linear-gradient(180deg, #e5e4f2 0%, #fafafe 100%);
    }
    .community .research_freelance .freelance_logo, .community .research_intern .intern_logo {
        width: 9.35rem;
    }
    .community .research_freelance .freelance_logo img, .community .research_intern .intern_logo img {
        width: 100%;
    }
    .community .research_freelance p, .community .research_intern p {
        font-size: .8rem;
    }
    .community .soon_bdg {
        background: #fff;
        color: #372580;
        border: 1px solid #58499385;
        border-radius: 0.25rem;
        padding: 0.1rem .5rem 0.2rem;
        font-size: .7rem;
        font-weight: 600;
    }

</style>
@endpush
@section('content')
<div class="row">
    <div class="col-lg-12 mt-5 pt-2">
        <div class="row">
            <div class="col-md-12">
                <h6 class="page_title">
                    <i class="fi fi-rr-network-user"></i>
                    My Community Details
                </h6>
                <div class="col-md-12 community">
                    <div class="row mt-4">
                        <div class="col-md-8">
                            <div class="white_box">
                                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Recusandae placeat nisi atque odio. Debitis in voluptate, suscipit tenetur nam commodi. Voluptatibus corrupti dignissimos ut officiis vitae omnis repudiandae animi eum maxime ullam tenetur aliquam aperiam illum ipsum, dicta natus, beatae reiciendis ipsam eos consequatur neque necessitatibus aliquid? Molestias, quas enim!
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="white_box">
                                <div class="research_freelance">
                                    <div class="freelance_logo">
                                        <img src="http://research_applicant.test/web/images/ra-freelance-logo-text.png" class="logo-light-mode" alt="">
                                    </div>
                                    <p class="my-2">We are launching freelance opportunities for qualified professionals seeking part-time or full-time research assignments, available exclusively to Research Café Members.</p>
                                    <span class="soon_bdg">Launching Soon</span>
                                </div>
                                <div class="research_intern mt-4">
                                    <div class="intern_logo">
                                        <img src="http://research_applicant.test/web/images/ra-intern-logo-text.png" class="logo-light-mode" alt="">
                                    </div>
                                    <p class="my-2">3-Month Internships with PhD Mentors — For Research Café Members Only.</p>
                                    <span class="soon_bdg">Coming Soon</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection