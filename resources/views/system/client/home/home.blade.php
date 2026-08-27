@extends('system.layouts.client')
@section('content')
    <section>
        <div class="breadcrumbs">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>
                            <i class="bi bi-wallet"></i><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-wallet" viewBox="0 0 16 16">
                            <path d="M0 3a2 2 0 0 1 2-2h13.5a.5.5 0 0 1 0 1H15v2a1 1 0 0 1 1 1v8.5a1.5 1.5 0 0 1-1.5 1.5h-12A2.5 2.5 0 0 1 0 12.5V3zm1 1.732V12.5A1.5 1.5 0 0 0 2.5 14h12a.5.5 0 0 0 .5-.5V5H2a1.99 1.99 0 0 1-1-.268zM1 3a1 1 0 0 0 1 1h12V2H2a1 1 0 0 0-1 1z"/>
                            </svg>
                            <span class="ml-2"> 
                                Wallet
                            </span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li class="active">1VTC=00.0000</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="content mt-3">
                <div class="animated fadeIn">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h4><i class="menu-icon ti-server text-white"></i><span style="margin-left:9px;">Balance </span></h4>
                                </div>
                                <div class="card-body wallet">
                                    <div class="d-flex justify-content-end">
                                        <h2 class="text-white wallet_num float-right m-b-15">
                                            39.0888 <small>XVT</small>
                                        </h2>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <p class="text-white">Combined Balance in USD*</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /# column -->
                        <div class="col-lg-6">
                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <div class="card bg-flat-color-1 text-light">
                                        <button class="btn-change1">
                                            <img class="img-fluid" src="https://d2qm0ujl2z05ua.cloudfront.net/icons/send.png">
                                            <h3>Send</h3>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="card bg-flat-color-3 text-light">
                                        <button class="btn-change2">
                                            <img class="img-fluid" src="https://d2qm0ujl2z05ua.cloudfront.net/icons/recieve.png">
                                            <h3>Receive</h3>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="card bg-flat-color-4 text-light" style="background-color:#fa4645;">
                                        <button class="btn-change3">
                                            <img class="img-fluid" src="https://d2qm0ujl2z05ua.cloudfront.net/icons/buy.png" >
                                            <h3>Buy</h3>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="card bg-flat-color-2 text-light">
                                        <button class="btn-change4">
                                           <img class="img-fluid" src="https://d2qm0ujl2z05ua.cloudfront.net/icons/exchange.png">
                                            <h3>Convert</h3>
                                        </button>
                                        <!-- <div class="card-body" style="background-color:#3b5998;">
                                            <div class="h4 m-0">
                                               <img class="img-fluid" src="{{asset('assets/img/icons/exchange.png')}}">
                                                <span>Convert</span>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                        </div><!-- /# column -->
                    </div>
                </div><!-- .animated -->
            </div><!-- .content -->
        </div><!-- /#right-panel -->
        <div class="content1 mt-3">
            <div class="animated fadeIn">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title">Transaction History</strong>
                            </div>
                            <div class="card-body p-0">
                                <table id="bootstrap-data-table-export" class="table table-bordered">
                                    <thead class="table-head">
                                        <tr>
                                            <th>Send/Receive</th>
                                            <th>Position</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Send</td>
                                            <td>Confirmed</td>
                                            <td>Edinburgh</td>
                                            <td>$320,800</td>
                                        </tr>
                                        <tr>
                                            <td>Receive</td>
                                            <td>Accountant</td>
                                            <td>Tokyo</td>
                                            <td>$170,750</td>
                                        </tr>
                                        <tr>
                                            <td>Receive</td>
                                            <td>Junior Technical Author</td>
                                            <td>San Francisco</td>
                                            <td>$86,000</td>
                                        </tr>
                                        <tr>
                                            <td>Receive</td>
                                            <td>Senior Javascript Developer</td>
                                            <td>Edinburgh</td>
                                            <td>$433,060</td>
                                        </tr>
                                        <tr>
                                            <td>Send</td>
                                            <td>Unconfirmed</td>
                                            <td>Edinburgh</td>
                                            <td>$320,800</td>
                                        </tr>
                                        <tr>
                                            <td>Receive</td>
                                            <td>Senior Javascript Developer</td>
                                            <td>Edinburgh</td>
                                            <td>$433,060</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- .animated -->
        </div><!-- .content -->
    </div>
</section>
@endsection














