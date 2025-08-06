<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <!-- <a href="#" class="brand-link" style="text-align:center"> -->
    <div href="#" class="brand-link" style="text-align:center">
      <!-- <img src="{{ url('assets/dist/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> -->
      <span class="brand-text font-weight-light">Admin</span>
      <!-- <span class="brand-text">{{ config('app.name') }}</span> -->
    </div>
    <!-- </a> -->
    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <!-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('img/test-logo.png') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="{{ url('admin/dashboard') }}" class="d-block">{{ Auth::user()->name }}</a>
        </div>
      </div> -->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            
            <li class="nav-item">
                <a href="{{ url('admin/dashboard') }}" class="nav-link @if(Request::segment(2) == 'dashboard') active @endif">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>
                    Dashboard
                </p>
                </a>
            </li>

            <li class="nav-item {{ (in_array(Request()->segment(2),['menu','slider','pages','teams','why-choose-us'])) ? 'menu-open' : '' }}"">
                <a href="#" class="nav-link {{ (in_array(Request()->segment(2),['menu','slider','pages','teams','why-choose-us'])) ? 'active' : '' }}">
                <i class="nav-icon fas fa-bars"></i>
                <p>
                    CMS
                    <i class="right fas fa-angle-left"></i>
                </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ url('admin/menu') }}" class="nav-link @if(Request::segment(2) == 'menu') active @endif">
                        <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                        <p>
                            Menu
                        </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('admin/slider') }}" class="nav-link @if(Request::segment(2) == 'slider') active @endif">
                        <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                        <p>
                            Slider
                        </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/pages') }}" class="nav-link @if(Request::segment(2) == 'pages') active @endif">
                        <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                        <p>
                            Pages
                        </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/teams') }}" class="nav-link @if(Request::segment(2) == 'teams') active @endif">
                        <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                        <p>
                            Teams
                        </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('admin/why-choose-us') }}" class="nav-link @if(Request::segment(2) == 'why-choose-us') active @endif">
                        <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                        <p>
                        Why Choose Us
                        </p>
                        </a>
                    </li>                   
                
                </ul>
            </li>

            <!-- <li class="nav-item">
                <a href="{{ url('admin/room') }}" class="nav-link @if(Request::segment(2) == 'room') active @endif">
                <i class="nav-icon fas fa-check"></i>
                <p>
                  Rooms
                  </p>
                </a>
            </li> -->

            <li class="nav-item">
                <a href="{{ url('admin/menu-categories') }}" class="nav-link @if(Request::segment(2) == 'menu-categories') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                Menu Category
                  </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/menus') }}" class="nav-link @if(Request::segment(2) == 'menus') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                  Menus
                  </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/dining') }}" class="nav-link @if(Request::segment(2) == 'dining') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                    Dining
                </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/offer') }}" class="nav-link @if(Request::segment(2) == 'offer') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                    Offer
                </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/blog') }}" class="nav-link @if(Request::segment(2) == 'blog') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                    Blogs
                </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/reviews') }}" class="nav-link @if(Request::segment(2) == 'reviews') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                  Reviews
                </p>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ url('admin/subscribers') }}" class="nav-link @if(Request::segment(2) == 'subscribers') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                Subscribers
                </p>
                </a>
            </li>

            <li class="nav-item {{ (in_array(Request()->segment(2),['gallery-categories','gallery'])) ? 'menu-open' : '' }}"">
                  <a href="#" class="nav-link {{ (in_array(Request()->segment(2),['gallery-categories','gallery'])) ? 'active' : '' }}">
                  <i class="nav-icon fas fa-bars"></i>
                  <p>
                      Gallery
                      <i class="right fas fa-angle-left"></i>
                  </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ url('admin/gallery-categories') }}" class="nav-link @if(Request::segment(2) == 'gallery-categories') active @endif">
                          <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                          <p>
                              Category
                          </p>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a href="{{ url('admin/gallery') }}" class="nav-link @if(Request::segment(2) == 'gallery') active @endif">
                          <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                          <p>
                          Gallery
                          </p>
                          </a>
                      </li>
                  
                  </ul>
            </li>

            <li class="nav-item {{ (in_array(Request()->segment(2),['faq-categories','faqs'])) ? 'menu-open' : '' }}"">
                  <a href="#" class="nav-link {{ (in_array(Request()->segment(2),['faq-categories','faqs'])) ? 'active' : '' }}">
                  <i class="nav-icon fas fa-bars"></i>
                  <p>
                      Faqs
                      <i class="right fas fa-angle-left"></i>
                  </p>
                  </a>
                  <ul class="nav nav-treeview">
                      <li class="nav-item">
                          <a href="{{ url('admin/faq-categories') }}" class="nav-link @if(Request::segment(2) == 'faq-categories') active @endif">
                          <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                          <p>
                              Category
                          </p>
                          </a>
                      </li>

                      <li class="nav-item">
                          <a href="{{ url('admin/faqs') }}" class="nav-link @if(Request::segment(2) == 'faqs') active @endif">
                          <i class="nav-icon fas fa-circle" style="font-size:5px;"></i>
                          <p>
                          Faqs
                          </p>
                          </a>
                      </li>
                  
                  </ul>
            </li>


            <!-- <li class="nav-item">
                <a href="{{ url('admin/contactus') }}" class="nav-link @if(Request::segment(2) == 'contactus') active @endif">
                <i class="nav-icon fas fa-file"></i>
                <p>
                  Contact Us
                  </p>
                </a>
            </li> -->

            <li class="nav-item">
                <a href="{{ url('admin/general') }}" class="nav-link @if(Request::segment(2) == 'general') active @endif">
                <i class="nav-icon fa fa-cog"></i>
                <p>
                  Site Setting
                  </p>
                </a>
            </li>
          
              <!-- <li class="nav-item">
                <a href="{{ url('admin/admin') }}" class="nav-link @if(Request::segment(2) == 'admin') active @endif">
                <i class="nav-icon fas fa-user"></i>
                <p>
                    Admin
                  </p>
                </a>
              </li> -->

              <li class="nav-item">
                <a href="{{ url('admin/seo-manager') }}" class="nav-link @if(Request::segment(2) == 'seo-manager') active @endif">
                <i class="nav-icon fas fa-globe"></i>
                <p>
                    Seo Manager
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('admin/update-admin') }}" class="nav-link @if(Request::segment(2) == 'update-admin') active @endif">
                <i class="nav-icon fas fa-user"></i>
                <p>
                    Admin Manager
                  </p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ url('admin/logout') }}" class="nav-link">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                <p>
                    Logout
                  </p>
                </a>
              </li>

        </ul>
      </nav>
      
    </div>
    
  </aside>