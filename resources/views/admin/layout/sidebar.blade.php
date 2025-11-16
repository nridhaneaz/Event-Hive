  <div class="main-sidebar">
            <aside id="sidebar-wrapper">
                <div class="sidebar-brand">
                    <a href="{{ route('admin_dashboard') }}">Admin Panel</a>
                </div>
                <div class="sidebar-brand sidebar-brand-sm">
                    <a href=""{{ route('admin_dashboard') }}></a>
                </div>

                <ul class="sidebar-menu">
 
                    <li class="{{ Request::is('admin/dashboard') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_dashboard') }}"><i class="fas fa-hand-point-right"></i> <span>Dashboard</span></a></li>
                     <li class="nav-item dropdown {{ Request::is('admin/setting/*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-cog"></i><span>Setting</span></a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::is('admin/setting/logo') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_setting_logo') }}"><i class="fas fa-angle-right"></i> Logo</a></li>
                    <li class="{{ Request::is('admin/setting/favicon') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_setting_favicon') }}"><i class="fas fa-angle-right"></i> Favicon</a></li>
                    <li class="{{ Request::is('admin/setting/banner') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_setting_banner') }}"><i class="fas fa-angle-right"></i> Banner</a></li>
                    <li class="{{ Request::is('admin/setting/footer') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_setting_footer') }}"><i class="fas fa-angle-right"></i> Footer</a></li>
                    <li class="{{ Request::is('admin/setting/ticket') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_setting_ticket') }}"><i class="fas fa-angle-right"></i> Ticket</a></li>
                    <li class="{{ Request::is('admin/setting/theme_color') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_setting_theme_color') }}"><i class="fas fa-angle-right"></i> Theme Color</a></li>
                </ul>
            </li>
                   {{--
                    <li class="nav-item dropdown active">
                        <a href="#" class="nav-link has-dropdown"><i class="fas fa-hand-point-right"></i><span>Dropdown Items</span></a>
                        <ul class="dropdown-menu">
                            <li class="active"><a class="nav-link" href=""><i class="fas fa-angle-right"></i> Item 1</a></li>
                            <li class=""><a class="nav-link" href=""><i class="fas fa-angle-right"></i> Item 2</a></li>
                        </ul>
                    </li>
                    --}}

                    <li class="{{ Request::is('admin/profile') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_profile') }}"><i class="fas fa-hand-point-right"></i> <span>Profile</span></a></li> 
                    <li class="{{ Request::is('admin/home-banner') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_home_banner_index') }}"><i class="fas fa-hand-point-right"></i> <span>Home Banner</span></a></li> 
                      <li class="{{ Request::is('admin/home-welcome') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_home_welcome') }}"><i class="fas fa-hand-point-right"></i> <span>Home welcome</span></a></li>
                      <li class="{{ Request::is('admin/home-counter') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_home_counter') }}"><i class="fas fa-hand-point-right"></i> <span>Home counter</span></a></li> 
                          <li class="{{ Request::is('admin/home-speaker') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_home_speaker') }}"><i class="fas fa-hand-point-right"></i> <span>Home Speaker</span></a></li>
                            <li class="{{ Request::is('admin/home-pricing') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_home_pricing') }}"><i class="fas fa-hand-point-right"></i> <span>Home Pricing</span></a></li>
                                <li class="{{ Request::is('admin/home-blog') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_home_blog') }}"><i class="fas fa-hand-point-right"></i> <span>Home Blog</span></a></li>
                                    <li class="{{ Request::is('admin/home-sponsor') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_home_sponsor') }}"><i class="fas fa-hand-point-right"></i> <span>Home Sponsor</span></a></li>
                      <li class="{{ Request::is('admin/contact-page') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_contact_page') }}"><i class="fas fa-hand-point-right"></i> <span>Contact Page</span></a></li>
                       <li class="{{ Request::is('admin/term-page') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_term_page') }}"><i class="fas fa-hand-point-right"></i> <span>Term Page</span></a></li>
                        <li class="{{ Request::is('admin/privacy-page') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_privacy_page') }}"><i class="fas fa-hand-point-right"></i> <span>Privacy Page</span></a></li>
                        <li class="{{ Request::is('admin/subscriber/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_subscriber_index') }}"><i class="fas fa-hand-point-right"></i> <span>Subscriber </span></a></li>
                    
                      
                         
                         <li class="nav-item dropdown {{ Request::is('admin/speaker/*') || Request::is('admin/schedule-day/*') || Request::is('admin/schedule/*') || Request::is('admin/speaker-schedule/*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-user-tie"></i><span>Speaker Section</span></a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::is('admin/speaker/*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_speaker_index') }}"><i class="fas fa-angle-right"></i> Speaker</a></li>
                    <li class="{{ Request::is('admin/schedule-day/*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_schedule_day_index') }}"><i class="fas fa-angle-right"></i> Schedule Days</a></li>
                    <li class="{{ Request::is('admin/schedule/*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_schedule_index') }}"><i class="fas fa-angle-right"></i> Schedule</a></li>
                    <li class="{{ Request::is('admin/speaker-schedule/*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_speaker_schedule_index') }}"><i class="fas fa-angle-right"></i> Speaker Schedules</a></li>
                </ul>
            </li>
                            
                         <li class="nav-item dropdown {{ Request::is('admin/sponsor-category/*') || Request::is('admin/sponsor/*') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown"><i class="fas fa-users-cog"></i><span>Sponsor Section</span></a>
                <ul class="dropdown-menu">
                    <li class="{{ Request::is('admin/sponsor-category/*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_sponsor_category_index') }}"><i class="fas fa-angle-right"></i> Sponsor Categories</a></li>
                    <li class="{{ Request::is('admin/sponsor/*') ? 'active' : '' }}"><a class="nav-link" href="{{ route('admin_sponsor_index') }}"><i class="fas fa-angle-right"></i> Sponsors</a></li>
                </ul>
            </li>
                         <li class="{{ Request::is('admin/organizer/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_organizer_index') }}"><i class="fas fa-hand-point-right"></i> <span>Organizer </span></a></li>  
                         <li class="{{ Request::is('admin/accommodation/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_accommodation_index') }}"><i class="fas fa-hand-point-right"></i> <span>Accommodation </span></a></li>  
                         <li class="{{ Request::is('admin/photo/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_photo_index') }}"><i class="fas fa-hand-point-right"></i> <span>Photo_Gallery </span></a></li>  
                         <li class="{{ Request::is('admin/video/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_video_index') }}"><i class="fas fa-hand-point-right"></i> <span>Video_Gallery </span></a></li>  
                          <li class="{{ Request::is('admin/faq/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_faq_index') }}"><i class="fas fa-hand-point-right"></i> <span>Faq </span></a></li>  
                            <li class="{{ Request::is('testimonial/faq/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_testimonial_index') }}"><i class="fas fa-hand-point-right"></i> <span>Testimonial </span></a></li>  
                            <li class="{{ Request::is('post/faq/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_post_index') }}"><i class="fas fa-hand-point-right"></i> <span>Blog</span></a></li>  
                              <li class="{{ Request::is('post/package/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_package_index') }}"><i class="fas fa-hand-point-right"></i> <span>Package</span></a></li>  

                               <li class="{{ Request::is('post/ticket/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_ticket_index') }}"><i class="fas fa-hand-point-right"></i> <span>Ticket</span></a></li>  
                                   <li class="{{ Request::is('admin/attendee/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_attendee_index') }}"><i class="fas fa-hand-point-right"></i> <span>Attendee</span></a></li>  
                                    <li class="{{ Request::is('admin/message/*') ?'active':'' }}"><a class="nav-link" href="{{ route('admin_message_index') }}"><i class="fas fa-hand-point-right"></i> <span>Message</span></a></li>  
                               
                </ul>
                </ul>      


                </ul>
            </aside>
        </div> 