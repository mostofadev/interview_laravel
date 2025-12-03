<nav class="bg-white shadow-md fixed w-full top-0 left-0 z-50">
  <ul class="flex gap-4 justify-center space-x-8 p-4 my-2 mx-4">


    @if (auth()->check() && auth()->user()->role == 'admin')
      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">
        Dashboard</li>
      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">
        <a href="{{ route('courses.index') }}">course</a>
      </li>
      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">User
      </li>
      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">buy
        course</li>
      <li
        class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300 py-2 px-4 bg-red-600 text-white rounded-lg">
        <form action="{{ route('logout') }}" method="post">@csrf<button type="submit">logout</button></form>
      </li>
    @elseif (auth()->check() && auth()->user()->role == 'user')
      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">
        Dashboard</li>

      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">my
        course</li>

      <li
        class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300 py-2 px-4 bg-red-600 text-white rounded-lg">
        <form action="{{ route('logout') }}" method="post">@csrf<button type="submit">logout</button></form>
      </li>
    @else
      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">
        <a href="/register">Register</a></li>

      <li class="px-4 text-gray-800 font-medium hover:text-blue-600 cursor-pointer transition-colors duration-300">
       <a href="/login">Login</a> </li>
    @endif
  </ul>
</nav>