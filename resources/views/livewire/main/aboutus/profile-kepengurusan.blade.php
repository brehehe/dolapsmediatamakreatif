<div>
    <section class="inner-header divider layer-overlay overlay-theme-colored-7"
        data-bg-img="{{ asset('assets/main') }}/images/bg/bg1.jpg">
        <div class="container pt-120 pb-60">
            <!-- Section Content -->
            <div class="section-content">
                <div class="row">
                    <div class="col-md-6">
                        <h2 class="text-theme-colored2 font-36">Profile Kepengurusan</h2>
                        <ol class="breadcrumb text-left mt-10 white">
                            <li><a href="/home">Home</a></li>
                            <li class="active">Profile Kepengurusan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section: Team -->
    <section id="team" class="bg-silver-deep">
        <div class="container">
            <div class="heading-line-bottom">
                <h3 class="heading-title">Profile Kepengurusan</h3>
            </div>
            <div class="row mtli-row-clearfix">
                @foreach ($member as $item)
                    <div class="col-xs-12 col-sm-6 col-md-4">
                        <div class="team-members border-bottom-theme-colored2px text-center maxwidth400 mb-30">
                            <div class="team-thumb">
                                <img class="img-fullwidth" alt="" src="{{ asset('storage/'. $item->foto) }}"
                                    style="width: 360px; height: 484px;">
                                <div class="team-overlay"></div>
                            </div>
                            <div class="team-details">
                                <h4 class="text-uppercase text-theme-colored font-weight-600 m-5">{{ $item->nama }}</h4>
                                <h6 class="text-gray font-13 font-weight-400 line-bottom-centered mt-0">{{ $item->jabatan }}
                                </h6>
                                <p class="hidden-md">{{ $item->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
