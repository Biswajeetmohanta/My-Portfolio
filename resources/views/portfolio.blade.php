<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Biswajit, portfolio, full stack dev, personal portfolio lifecodes, portfolio design, portfolio website, personal portfolio" />
    <meta name="description" content="Welcome to Biswajit's Portfolio. Full-Stack Web Developer" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Favicon -->
    <link id='favicon' rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-png">
    <title>Portfolio | {{ $setting->name ?? 'Biswajit Mohanta' }}</title>
</head>
<body oncontextmenu="return false">

<!-- pre loader -->
<!-- <div class="loader-container">
  <img draggable="false" src="./assets/images/preloader.gif" alt="">
</div> -->

<!-- navbar starts -->
<header>
        <a href="/" class="logo"><i class="fas fa-chess-king"></i> {{ explode(' ', $setting->name ?? 'Biswajit')[0] }}</a>

        <div id="menu" class="fas fa-bars"></div>
        <nav class="navbar">
            <ul>
            <li><a class="active" href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#education">Education</a></li>
            <li><a href="#experience">Experience</a></li>
            <li><a href="#work">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
</header>
<!-- navbar ends -->


<!-- hero section starts -->
<section class="home" id="home">
    <div id="particles-js"></div>

    <div class="content">
    <h2>Hi There,<br/> I'm {{ explode(' ', $setting->name ?? 'Biswajit')[0] }} <span>{{ explode(' ', $setting->name ?? 'Mohanta')[1] ?? '' }}</span></h2>
    <p>i am into <span class="typing-text"></span></p>
    <a href="#about" class="btn"><span>About Me</span>
      <i class="fas fa-arrow-circle-down"></i>
    </a>
    <div class="socials">
        <ul class="social-icons">
          @if($setting->linkedin)<li><a class="linkedin" aria-label="LinkedIn" href="{{ $setting->linkedin }}" target="_blank"><i class="fab fa-linkedin"></i></a></li>@endif
          @if($setting->github)<li><a class="github" aria-label="GitHub" href="{{ $setting->github }}" target="_blank"><i class="fab fa-github"></i></a></li>@endif
          @if($setting->twitter)<li><a class="twitter" aria-label="Twitter" href="{{ $setting->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a></li>@endif
          @if($setting->instagram)<li><a class="instagram" aria-label="Instagram" href="{{ $setting->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a></li>@endif
          @if($setting->facebook)<li><a class="facebook" aria-label="Facebook" href="{{ $setting->facebook }}" target="_blank"><i class="fab fa-facebook"></i></a></li>@endif
        </ul>
      </div>
    </div>
<div class="image">
    <img draggable="false" class="tilt" src="{{ asset('assets/images/hero.png') }}" alt="">
</div>
</section>
<!-- hero section ends -->


<!-- about section starts -->
<section class="about" id="about">
    <h2 class="heading"><i class="fas fa-user-alt"></i> About <span>Me</span></h2>
    
    <div class="row">

    <div class="image">
        <img draggable="false" class="tilt" src="{{ $setting->about_image ? asset($setting->about_image) : asset('assets/images/pic.jpeg') }}" alt="">
    </div>
    <div class="content">
        <h3>I'm {{ $setting->name }}</h3>
        <span class="tag">{{ $setting->title ?? 'Full-Stack Developer' }}</span>
        
        <p>{!! nl2br(e($setting->about)) !!}</p>
        
        <div class="box-container">
            <!-- <div class="box">
              <p><span> age: </span> 20</p>
              <p><span> phone : </span> +91 XXX-XXX-XXXX</p>
            </div> -->
            <div class="box">
              <p><span> email : </span> {{ $setting->email }}</p>
              <p><span> place : </span> {{ $setting->address }}</p>
            </div>
        </div>
        
        @if($setting->resume_path)
        <div class="resumebtn">
            <a href="{{ asset($setting->resume_path) }}" target="_blank" class="btn"><span>Resume</span>
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
        @endif

    </div>
    </div>
</section>
<!-- about section ends -->

<!-- skills section starts -->
<section class="skills" id="skills">

    <h2 class="heading"><i class="fas fa-laptop-code"></i> Skills & <span>Abilities</span></h2>

    <div class="container">
          <div class="row" id="skillsContainer">
            @foreach($skills as $skill)
            <div class="bar">
              <div class="info">
                @if($skill->icon)
                <img src="{{ asset($skill->icon) }}"/>
                @endif
                <span>{{ $skill->name }}</span>
              </div>
            </div>
            @endforeach
      </div>
</div>
</section>
<!-- skills section ends -->


<!-- education section starts -->
<section class="education" id="education">

  <h1 class="heading"><i class="fas fa-graduation-cap"></i> My <span>Education</span></h1>

    <p class="qoute">Education is not the learning of facts, but the training of the mind to think.</p>

    <div class="box-container">
    @foreach($educations as $education)
    <div class="box">
        <div class="content">
        <h3>{{ $education->degree }}</h3>
        <p>{{ $education->institution }}</p>
        <h4>{{ $education->duration }}</h4>
        @if($education->description)
        <p>{{ $education->description }}</p>
        @endif
        </div>
    </div>
    @endforeach
</div>
</section>
<!-- education section ends -->


<!-- work project section starts -->
<section class="work" id="work">

  <h2 class="heading"><i class="fas fa-laptop-code"></i> Projects <span>Made</span></h2>

  <div class="box-container">
    @foreach($projects as $project)
    <div class="box tilt">
      @if($project->image_url)
      <img draggable="false" src="{{ asset($project->image_url) }}" alt="{{ $project->title }}" />
      @endif
      <div class="content">
        <div class="tag">
        <h3>{{ $project->title }}</h3>
        </div>
        <div class="desc">
          @if($project->description)
          <p>{{ $project->description }}</p>
          @endif
          <div class="btns">
            @if($project->link)
            <a href="{{ $project->link }}" class="btn" target="_blank"><i class="fas fa-eye"></i> View</a>
            @endif
            @if($project->github_link)
            <a href="{{ $project->github_link }}" class="btn" target="_blank">Code <i class="fas fa-code"></i></a>
            @endif
          </div>
        </div>
      </div>
    </div>
    @endforeach
</div>

<div class="viewall">
  <a href="{{ $setting->github ?? '#' }}" class="btn"><span>View All</span>
    <i class="fas fa-arrow-right"></i>
</a>
</div>

</section>
<!-- work project section ends -->

<!-- experience section starts -->
<section class="experience" id="experience">
  <h2 class="heading"><i class="fas fa-briefcase"></i> Experience </h2>
  <div class="timeline">
    @foreach($experiences as $experience)
    <div class="container @if($loop->iteration % 2 == 0) right @else left @endif">
      <div class="content">
        <div class="tag">
          <h2>{{ $experience->company }}</h2>
        </div>
        <div class="desc">
            <h3>{{ $experience->role }}</h3>
            <p>{{ $experience->duration }}</p>
            @if($experience->description)
            <p>{{ $experience->description }}</p>
            @endif
        </div>
      </div>
    </div>
    @endforeach
  </div>
</section>
<!-- experience section ends -->

<!-- contact section starts -->
<section class="contact" id="contact">
  
  <h2 class="heading"><i class="fas fa-headset"></i> Get in <span>Touch</span></h2>

  <div class="container">
    <div class="content">
      <div class="image-box">
        <img draggable="false" src="{{ asset('assets/images/contact1.png') }}" alt="">
      </div>
    <form id="contact-form" action="{{ route('contact.store') }}" method="POST">
      @csrf
      <div class="form-group">
        <div class="field">
          <input type="text" name="name" placeholder="Name" required>
          <i class='fas fa-user'></i>
        </div>
        <div class="field">
          <input type="text" name="email" placeholder="Email" required>
          <i class='fas fa-envelope'></i>
        </div>
        <div class="field">
          <input type="text" name="phone" placeholder="Phone">
          <i class='fas fa-phone-alt'></i>
        </div>
        <div class="message">
        <textarea placeholder="Message" name="message" required></textarea>
        <i class="fas fa-comment-dots"></i>
        </div>
        </div>
      <div class="button-area">
        <button type="submit">
          Submit <i class="fa fa-paper-plane"></i></button>
      </div>
    </form>
  </div>
  </div>
</section>
<!-- contact section ends -->


<!-- footer section starts -->
<section class="footer">

  <div class="box-container">

      <div class="box">
          <h3>Biswajit's Portfolio</h3>
          <p>Thank you for visiting my personal portfolio website. Connect with me over socials. <br/> <br/> Keep Rising 🚀. Connect with me over live chat!</p>
      </div>

      <div class="box">
          <h3>quick links</h3>
          <a href="#home"><i class="fas fa-chevron-circle-right"></i> home</a>
          <a href="#about"><i class="fas fa-chevron-circle-right"></i> about</a>
          <a href="#skills"><i class="fas fa-chevron-circle-right"></i> skills</a>
          <a href="#education"><i class="fas fa-chevron-circle-right"></i> education</a>
          <a href="#experience"><i class="fas fa-chevron-circle-right"></i> experience</a>
          <a href="#work"><i class="fas fa-chevron-circle-right"></i> projects</a>
      </div>

      <div class="box">
          <h3>contact info</h3>
          <p> <i class="fas fa-phone"></i>{{ $setting->phone }}</p>
          <p> <i class="fas fa-envelope"></i>{{ $setting->email }}</p>
          <p> <i class="fas fa-map-marked-alt"></i>{{ $setting->address }}</p>
          <div class="share">

              <a href="https://www.linkedin.com/in/itsmebiswajeet" class="fab fa-linkedin" aria-label="LinkedIn" target="_blank"></a>
              <a href="https://github.com/Biswajeetmohanta123" class="fab fa-github" aria-label="GitHub" target="_blank"></a>
              <a href="mailto:biswajeetmohanta123@gmail.com" class="fas fa-envelope" aria-label="Mail" target="_blank"></a>
              <!-- <a href="https://twitter.com/jigar_sable" class="fab fa-twitter" aria-label="Twitter" target="_blank"></a> -->
              <a href="https://t.me/Biswajeet_005" class="fab fa-telegram-plane" aria-label="Telegram" target="_blank"></a>
          </div>
      </div>
  </div>

  <h1 class="credit">Designed with <i class="fa fa-heart pulse"></i> by <a href="#"> {{ $setting->name }}</a></h1>

</section>
<!-- footer section ends -->


<!-- scroll top btn -->
<a href="#home" aria-label="ScrollTop" class="fas fa-angle-up" id="scroll-top"></a>
<!-- scroll back to top -->


<!-- ==== ALL MAJOR JAVASCRIPT CDNS STARTS ==== -->
<!-- jquery cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- typed.js cdn -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/typed.js/2.0.5/typed.min.js" integrity="sha512-1KbKusm/hAtkX5FScVR5G36wodIMnVd/aP04af06iyQTkD17szAMGNmxfNH+tEuFp3Og/P5G32L1qEC47CZbUQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- particle.js links -->
<script src="{{ asset('assets/js/particles.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

<!-- vanilla tilt.js links -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js" integrity="sha512-SttpKhJqONuBVxbRcuH0wezjuX+BoFoli0yPsnrAADcHsQMW8rkR84ItFHGIkPvhnlRnE2FaifDOUw+EltbuHg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- scroll reveal anim -->
<script src="https://unpkg.com/scrollreveal"></script>

<!-- ==== ALL MAJOR JAVASCRIPT CDNS ENDS ==== -->

<script>
    // Global variables for script.js
    window.portfolioConfig = {
        userName: "{{ $setting->name ?? 'Biswajit Mohanta' }}",
        typingStrings: {!! json_encode(explode(',', $setting->typing_text ?? 'frontend development, backend development, web designing, android development, web development')) !!}
    };
</script>
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>
