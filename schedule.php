<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="img/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <script src="js/schedulescript.js"></script>
    <title>Movies Schedule</title>
</head>

<body class="bg-gray-100 text-gray-900">
    <?php include('header.php'); ?>

    <div class="schedule-section p-8">
        <h1 class="text-4xl font-bold mb-8">Schedule</h1>
        <div class="schedule-dates flex space-x-4 mb-8">
            <div class="schedule-item p-4 bg-white shadow rounded">March 10, 2019</div>
            <div class="schedule-item p-4 bg-blue-500 text-white shadow rounded">March 11, 2019</div>
            <div class="schedule-item p-4 bg-white shadow rounded">March 12, 2019</div>
            <div class="schedule-item p-4 bg-white shadow rounded">March 13, 2019</div>
            <div class="schedule-item p-4 bg-white shadow rounded">March 14, 2019</div>
        </div>
        <div class="schedule-table">
            <table class="min-w-full bg-white shadow rounded-lg">
                <thead>
                    <tr>
                        <th class="py-4 px-6 bg-gray-200 text-left">SHOW</th>
                        <th class="py-4 px-6 bg-gray-200 text-left">SCHEDULE IN CINEMA</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="fade-scroll border-b">
                        <td class="py-4 px-6">
                            <h2 class="text-2xl font-semibold">Captain Marvel</h2>
                            <div class="flex items-center space-x-2 mt-2">
                                <i class="far fa-clock"></i> <span>125m</span> <i class="fas fa-desktop"></i> <span>IMAX</span>
                            </div>
                            <h3 class="mt-4 font-semibold">SYNOPSIS</h3>
                            <p class="mt-2">Ethan and team take on their most impossible mission yet, eradicating the Syndicate - an International rogue organization.</p>
                            <div class="schedule-item details-button mt-4 p-2 bg-blue-500 text-white rounded cursor-pointer">DETAILS</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">Private Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">1:00 PM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">VIP Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">1:00 PM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type">
                                <h3 class="font-semibold">Main Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">1:00 PM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="fade-scroll border-b">
                        <td class="py-4 px-6">
                            <h2 class="text-2xl font-semibold">Captain Marvel</h2>
                            <div class="flex items-center space-x-2 mt-2">
                                <i class="far fa-clock"></i> <span>125m</span> <i class="fas fa-desktop"></i> <span>IMAX</span>
                            </div>
                            <h3 class="mt-4 font-semibold">SYNOPSIS</h3>
                            <p class="mt-2">Ethan and team take on their most impossible mission yet, eradicating the Syndicate - an International rogue organization.</p>
                            <div class="schedule-item details-button mt-4 p-2 bg-blue-500 text-white rounded cursor-pointer">DETAILS</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">Private Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">VIP Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type">
                                <h3 class="font-semibold">Main Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="fade-scroll border-b">
                        <td class="py-4 px-6">
                            <h2 class="text-2xl font-semibold">Captain Marvel</h2>
                            <div class="flex items-center space-x-2 mt-2">
                                <i class="far fa-clock"></i> <span>125m</span> <i class="fas fa-desktop"></i> <span>IMAX</span>
                            </div>
                            <h3 class="mt-4 font-semibold">SYNOPSIS</h3>
                            <p class="mt-2">Ethan and team take on their most impossible mission yet, eradicating the Syndicate - an International rogue organization.</p>
                            <div class="schedule-item details-button mt-4 p-2 bg-blue-500 text-white rounded cursor-pointer">DETAILS</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">Private Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">VIP Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type">
                                <h3 class="font-semibold">Main Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="fade-scroll border-b">
                        <td class="py-4 px-6">
                            <h2 class="text-2xl font-semibold">Captain Marvel</h2>
                            <div class="flex items-center space-x-2 mt-2">
                                <i class="far fa-clock"></i> <span>125m</span> <i class="fas fa-desktop"></i> <span>IMAX</span>
                            </div>
                            <h3 class="mt-4 font-semibold">SYNOPSIS</h3>
                            <p class="mt-2">Ethan and team take on their most impossible mission yet, eradicating the Syndicate - an International rogue organization.</p>
                            <div class="schedule-item details-button mt-4 p-2 bg-blue-500 text-white rounded cursor-pointer">DETAILS</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">Private Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">VIP Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type">
                                <h3 class="font-semibold">Main Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="fade-scroll border-b">
                        <td class="py-4 px-6">
                            <h2 class="text-2xl font-semibold">Captain Marvel</h2>
                            <div class="flex items-center space-x-2 mt-2">
                                <i class="far fa-clock"></i> <span>125m</span> <i class="fas fa-desktop"></i> <span>IMAX</span>
                            </div>
                            <h3 class="mt-4 font-semibold">SYNOPSIS</h3>
                            <p class="mt-2">Ethan and team take on their most impossible mission yet, eradicating the Syndicate - an International rogue organization.</p>
                            <div class="schedule-item details-button mt-4 p-2 bg-blue-500 text-white rounded cursor-pointer">DETAILS</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">Private Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">VIP Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type">
                                <h3 class="font-semibold">Main Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr class="fade-scroll border-b">
                        <td class="py-4 px-6">
                            <h2 class="text-2xl font-semibold">Captain Marvel</h2>
                            <div class="flex items-center space-x-2 mt-2">
                                <i class="far fa-clock"></i> <span>125m</span> <i class="fas fa-desktop"></i> <span>IMAX</span>
                            </div>
                            <h3 class="mt-4 font-semibold">SYNOPSIS</h3>
                            <p class="mt-2">Ethan and team take on their most impossible mission yet, eradicating the Syndicate - an International rogue organization.</p>
                            <div class="schedule-item details-button mt-4 p-2 bg-blue-500 text-white rounded cursor-pointer">DETAILS</div>
                        </td>
                        <td class="py-4 px-6">
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">Private Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type mb-4">
                                <h3 class="font-semibold">VIP Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                            <div class="hall-type">
                                <h3 class="font-semibold">Main Hall</h3>
                                <div class="flex space-x-4 mt-2">
                                    <div class="schedule-item"><i class="far fa-clock"></i></div>
                                    <div class="schedule-item">09:00 AM</div>
                                    <div class="schedule-item">11:30 AM</div>
                                    <div class="schedule-item">06:00 PM</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <?php include('footer.php'); ?>

    <script src="scripts/jquery-3.3.1.min.js"></script>
    <script src="scripts/owl.carousel.min.js"></script>
    <script src="scripts/script.js"></script>
</body>

</html>