<x-app-layout>
    <div class="relative flex items-top justify-center min-h-screen bg-gray-100 dark:bg-gray-900 sm:items-center py-4 sm:pt-0">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-center pt-8 sm:justify-start sm:pt-0">
                Hello World
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            // Geo - Get user's postal code
            function getUserPostalCode() {
                if ('geolocation' in navigator) {
                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            
                            console.log('Coordinates:', lat, lng);
                            
                            // Use reverse geocoding to get postal code
                            fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${lat}&longitude=${lng}&localityLanguage=sk`)
                                .then(response => response.json())
                                .then(data => {
                                    const postalCode = data.postcode || data.postalCode;
                                    console.log('Postal Code (PSČ):', postalCode);
                                    console.log('Full address data:', data);
                                })
                                .catch(error => {
                                    console.error('Error getting postal code:', error);
                                    
                                    // Fallback - try OpenStreetMap Nominatim API
                                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
                                        .then(response => response.json())
                                        .then(data => {
                                            const postalCode = data.address?.postcode;
                                            console.log('Postal Code (PSČ) from fallback:', postalCode);
                                            console.log('Full address data from fallback:', data);
                                        })
                                        .catch(fallbackError => {
                                            console.error('Fallback API also failed:', fallbackError);
                                        });
                                });
                        },
                        function(error) {
                            console.error('Geolocation error:', error.message);
                            switch(error.code) {
                                case error.PERMISSION_DENIED:
                                    console.log('User denied the request for Geolocation.');
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    console.log('Location information is unavailable.');
                                    break;
                                case error.TIMEOUT:
                                    console.log('The request to get user location timed out.');
                                    break;
                                default:
                                    console.log('An unknown error occurred.');
                                    break;
                            }
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 600000
                        }
                    );
                } else {
                    console.log('Geolocation is not supported by this browser.');
                }
            }
            
            // Auto-run when page loads
            document.addEventListener('DOMContentLoaded', function() {
                getUserPostalCode();
            });
        </script>
    @endpush
</x-app-layout>
