@extends('system.layouts.client')
@section('content')
    <section>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>
                        <i class="fa fa-user"></i> 
                            <span class="ml-2"> 
                             Profile
                            </span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="{{route('home')}}">Dashboard</a></li>
                            <li><a href="javascript:void(0);" class="active">Profile</a></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content mt-3">
            <div class="animated fadeIn">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Official Information</strong>
                            </div>
                            <div class="card-body">
                                <form> 
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">First Name</label>
                                                <p class="text-muted">{{Auth::user()->first_name ? Auth::user()->first_name : 'Not available' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Last name</label>
                                                <p class="text-muted">{{ isset(Auth::user()->last_name) ? Auth::user()->last_name : 'Not available' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Username</label>
                                                <p class="text-muted">{{ Auth::user()->username}}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Email Address</label>
                                                <p class="text-muted">{{ Auth::user()->email}}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Phone Number</label>
                                                <p class="text-muted">{{ isset(Auth::user()->mobile) ? ' + ' . Auth::user()->mobile : 'Not available' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Address</label>
                                                <p class="text-muted">{{ isset(Auth::user()->street_address) ? Auth::user()->street_address : 'Not available' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">City</label>
                                                    <p class="text-muted">{{ isset(Auth::user()->city) ? Auth::user()->city : 'Not available' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Country</label>
                                                    <p class="text-muted">{{ isset(Auth::user()->country) ? Auth::user()->country : 'USA' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Postal Code</label>
                                                <p class="text-muted">{{ isset(Auth::user()->post_code) ? Auth::user()->post_code : 'Not available' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">State/Province</label>
                                                    <p class="text-muted">{{ isset(Auth::user()->state) ? Auth::user()->state : 'Not available' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                       <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Vistacoin INVEX Receiving Wallet</label>
                                                <p class="text-muted">{{ isset(Auth::user()->wallet_address) ? Auth::user()->wallet_address : 'Not available' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                       <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="text-bold-600 black text-dark">Social Security Number or Personal Tax ID Number</label>
                                                <p class="text-muted">{{ isset(Auth::user()->tax_id) ? Auth::user()->tax_id : 'Not available' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="{{route('profile.edit')}}" class="btn btn-info float-md-right card-header-primary"><i class=" zmdi zmdi-edit"></i> Edit Profile</a>
                                    <div class="clearfix"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                       <div class="card">
                            <div class="card-header">
                                <strong class="card-title mb-3">Profile Card</strong>
                            </div>
                            <div class="card-body">
                                <div class="mx-auto d-block">
                                @if(Auth::user()->profile_image == NULL || Auth::user()->profile_image == "")
                                    <img class="rounded-circle mx-auto d-block" src="https://d2ip1nt5ksidae.cloudfront.net/icons/default-avatar.png" alt="Card image cap">
                                @else
                                <img src="{{ asset('app-assets/images/client/profile/medium/' . Auth::user()->profile_image) }}" class="rounded-circle" alt="Client image">
                                @endif  
                                   
                                    <h5 class="text-sm-center mt-2 mb-1">{{ Auth::user()->username}}</h5>
                                    <!-- <div class="location text-sm-center"><i class="fa fa-map-marker"></i> {{Auth::user()->country}}</div> -->
                                </div>
                                <hr>
                                <div class="card-text text-sm-center">
                                    <a href="#"><i class="fa fa-facebook pr-1"></i></a>
                                    <a href="#"><i class="fa fa-twitter pr-1"></i></a>
                                    <a href="#"><i class="fa fa-linkedin pr-1"></i></a>
                                    <a href="#"><i class="fa fa-pinterest pr-1"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection














