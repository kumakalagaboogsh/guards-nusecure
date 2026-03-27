<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NU-SECURE Login | Smart Visitor Monitoring System | University Access</title>
  <meta name="description" content="Secure login portal for NU-SECURE Smart Visitor Monitoring System. Access your university visitor management dashboard with email and password authentication.">
  <meta name="keywords" content="NU-SECURE, visitor monitoring, university login, smart security, visitor management system, campus security">
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="NU-SECURE Login | Smart Visitor Monitoring System">
  <meta property="og:description" content="Secure login portal for NU-SECURE Smart Visitor Monitoring System. Access your university visitor management dashboard.">
  
  <link href="{{ asset('css/main.css') }}" rel="stylesheet">
  
  <script type="module" async src="https://static.rocket.new/rocket-web.js?_cfg=https%3A%2F%2Fnusecure8301back.builtwithrocket.new&_be=https%3A%2F%2Fappanalytics.rocket.new&_v=0.1.17"></script>
  <script type="module" defer src="https://static.rocket.new/rocket-shot.js?v=0.0.2"></script>
  </head>
<body>
  <main class="min-h-screen bg-[#35408f] flex flex-col justify-start items-center gap-[15px] sm:gap-[20px] md:gap-[25px] lg:gap-[30px] w-full h-full" id="1:3517">
    
    <!-- Header Section with Branding -->
    <header class="flex flex-col justify-start items-center w-auto mt-[32px] sm:mt-[48px] md:mt-[56px] lg:mt-[64px]" id="1_3517_457_64_366_96">
      <h1 class="text-[24px] sm:text-[32px] md:text-[40px] lg:text-[48px] font-inter font-extrabold leading-[30px] sm:leading-[40px] md:leading-[50px] lg:leading-[59px] text-left text-[#ffffff] w-auto" id="1:3519">
        NU-SECURE
      </h1>
      <p class="text-[12px] sm:text-[16px] md:text-[20px] lg:text-[24px] font-inter font-normal leading-[15px] sm:leading-[20px] md:leading-[25px] lg:leading-[30px] text-left w-auto -mt-[2px] sm:-mt-[3px] md:-mt-[3px] lg:-mt-[4px]" id="1:3520">
        <span class="text-[#ffd41d]">S</span><span class="text-[#ffffff]">mart </span><span class="text-[#ffd41d]">V</span><span class="text-[#ffffff]">isitor </span><span class="text-[#ffd41d]">M</span><span class="text-[#ffffff]">onitoring </span><span class="text-[#ffd41d]">System</span>
      </p>
    </header>

    <!-- Login Card Section -->
    <section class="flex flex-col justify-start items-center gap-[11px] sm:gap-[16px] md:gap-[19px] lg:gap-[22px] w-[90%] sm:w-[80%] md:w-[60%] lg:w-[34%] h-auto bg-[#ffffff] rounded-[20px] pt-[13px] sm:pt-[19px] md:pt-[22px] lg:pt-[26px] pr-[13px] sm:pr-[19px] md:pr-[22px] lg:pr-[26px] pb-[13px] sm:pb-[19px] md:pb-[22px] lg:pb-[26px] pl-[13px] sm:pl-[19px] md:pl-[22px] lg:pl-[26px] mb-[5px] sm:mb-[7px] md:mb-[8px] lg:mb-[10px]" id="1_3517_416_191_448_532">
      
      <!-- University Logo -->
      <div class="w-[44px] sm:w-[60px] md:w-[74px] lg:w-[88px] h-[53px] sm:h-[72px] md:h-[89px] lg:h-[106px]" id="1:3521">
        <img src="{{ asset('assets/images/img_image_1.png') }}" class="w-full h-full object-contain" alt="NU University Shield Logo" />
      </div>

      <!-- Login Form -->
      <form class="flex flex-col gap-[12px] sm:gap-[16px] md:gap-[20px] lg:gap-[24px] justify-start items-start w-[86%] h-auto bg-[#ffffff] border-[1px] border-solid border-[#d9d9d9] rounded-[8px] pt-[12px] sm:pt-[16px] md:pt-[20px] lg:pt-[24px] pr-[12px] sm:pr-[16px] md:pr-[20px] lg:pr-[24px] pb-[12px] sm:pb-[16px] md:pb-[20px] lg:pb-[24px] pl-[12px] sm:pl-[16px] md:pr-[20px] lg:pl-[24px] mb-[5px] sm:mb-[7px] md:mb-[8px] lg:mb-[10px]" id="1:3522" onsubmit="handleLogin(event)">
        
        <!-- Email Field -->
        <div class="flex flex-col gap-[4px] sm:gap-[6px] md:gap-[7px] lg:gap-[8px] justify-start items-start w-full" id="I1:3522;2144:4295">
          <label for="email" class="text-[14px] sm:text-[15px] md:text-[15px] lg:text-[16px] font-inter font-normal leading-[18px] sm:leading-[19px] md:leading-[19px] lg:leading-[20px] text-left text-[#1e1e1e] w-auto" id="I1:3522;2144:4295;280:14320">
            Email
          </label>
          <input 
            type="email" 
            id="email" 
            name="email"
            class="w-full border-[1px] border-solid border-[#d9d9d9] rounded-[8px] bg-[#ffffff] pt-[6px] sm:pt-[8px] md:pt-[10px] lg:pt-[12px] pr-[6px] sm:pr-[8px] md:pr-[10px] lg:pr-[12px] pb-[6px] sm:pb-[8px] md:pb-[10px] lg:pb-[12px] pl-[6px] sm:pl-[8px] md:pl-[10px] lg:pl-[12px] focus:outline-none focus:ring-2 focus:ring-[#35408f] focus:border-transparent transition-all duration-300" 
            placeholder="Enter your email"
            required
            id="I1:3522;2144:4295;565:14989"
          />
        </div>

        <!-- Password Field -->
        <div class="flex flex-col gap-[4px] sm:gap-[6px] md:gap-[7px] lg:gap-[8px] justify-start items-start w-full" id="I1:3522;2144:4304">
          <label for="password" class="text-[14px] sm:text-[15px] md:text-[15px] lg:text-[16px] font-inter font-normal leading-[18px] sm:leading-[19px] md:leading-[19px] lg:leading-[20px] text-left text-[#1e1e1e] w-auto" id="I1:3522;2144:4304;280:14320">
            Password
          </label>
          <input 
            type="password" 
            id="password" 
            name="password"
            class="w-full border-[1px] border-solid border-[#d9d9d9] rounded-[8px] bg-[#ffffff] pt-[6px] sm:pt-[8px] md:pt-[10px] lg:pt-[12px] pr-[6px] sm:pr-[8px] md:pr-[10px] lg:pr-[12px] pb-[6px] sm:pb-[8px] md:pb-[10px] lg:pb-[12px] pl-[6px] sm:pl-[8px] md:pl-[10px] lg:pl-[12px] focus:outline-none focus:ring-2 focus:ring-[#35408f] focus:border-transparent transition-all duration-300" 
            placeholder="Enter your password"
            required
            id="I1:3522;2144:4304;565:14989"
          />
        </div>

        <!-- Sign In Button -->
        <button 
          type="submit"
          class="w-full text-[14px] sm:text-[15px] md:text-[15px] lg:text-[16px] font-inter font-normal leading-[18px] sm:leading-[19px] md:leading-[19px] lg:leading-[20px] text-left text-[#f5f5f5] bg-[#5d5d5d] border-[1px] border-solid border-[#5d5d5d] rounded-[8px] pt-[4px] sm:pt-[6px] md:pt-[7px] lg:pt-[8px] pr-[17px] sm:pr-[23px] md:pr-[28px] lg:pr-[34px] pb-[4px] sm:pb-[6px] md:pb-[7px] lg:pb-[8px] pl-[17px] sm:pl-[23px] md:pl-[28px] lg:pl-[34px] hover:bg-[#4a4a4a] hover:border-[#4a4a4a] active:scale-95 transition-all duration-300 cursor-pointer text-center"
          id="I1:3522;2167:17614;2072:9461"
        >
          Sign In
        </button>

        <!-- Forgot Password Link -->
        <a 
          href="#forgot-password" 
          class="text-[14px] sm:text-[15px] md:text-[15px] lg:text-[16px] font-inter font-normal leading-[18px] sm:leading-[19px] md:leading-[19px] lg:leading-[20px] text-left underline text-[#35408f] w-auto mb-[9px] sm:mb-[12px] md:mb-[15px] lg:mb-[18px] hover:text-[#2a3470] transition-colors duration-300"
          id="I1:3522;2236:15494;2087:8471"
          onclick="handleForgotPassword(event)"
        >
          Forgot password?
        </a>
      </form>
    </section>
  </main>

  <script>
    function handleLogin(event) {
      event.preventDefault();
      
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      
      if (!email || !password) {
        alert('Please fill in all fields');
        return;
      }
      
      // Basic email validation
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        alert('Please enter a valid email address');
        return;
      }
      
      // Simulate login process
      const submitButton = document.querySelector('button[type="submit"]');
      const originalText = submitButton.textContent;
      
      submitButton.textContent = 'Signing In...';
      submitButton.disabled = true;
      submitButton.classList.add('opacity-50', 'cursor-not-allowed');
      
      setTimeout(() => {
        // Reset button state
        submitButton.textContent = originalText;
        submitButton.disabled = false;
        submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
        
        // Simulate successful login
        alert('Login successful! Redirecting to dashboard...');
        // In a real application, you would redirect to the dashboard
        // window.location.href = '/dashboard';
      }, 2000);
    }
    
    function handleForgotPassword(event) {
      event.preventDefault();
      alert('Password reset functionality would be implemented here. Please contact your system administrator.');
    }
    
    // Add focus states for better accessibility
    document.addEventListener('DOMContentLoaded', function() {
      const inputs = document.querySelectorAll('input');
      inputs.forEach(input => {
        input.addEventListener('focus', function() {
          this.parentElement.classList.add('ring-2', 'ring-[#35408f]');
        });
        
        input.addEventListener('blur', function() {
          this.parentElement.classList.remove('ring-2', 'ring-[#35408f]');
        });
      });
    });
  </script>
</body>
</html>