(function ($, Drupal, drupalSettings) {
  Drupal.behaviors.distanceCalculator = {
    attach: function (context, settings) {
      const config = drupalSettings.distanceCalculator || {};
      const apiKey = config.apiKey;

      if (!apiKey) {
        console.error('Google Maps API key is missing in settings.');
        return;
      }

      // Helper: Initialize the Distance Calculator logic after Maps loads.
      function initDistanceCalculator() {
        once('distance-calculator', '#from_address, #to_address', context).forEach((element) => {
          if (typeof google === 'undefined' || !google.maps || !google.maps.places) {
            console.error('Google Maps Places API is not loaded.');
            return;
          }
      
          const fromInput = document.getElementById('from_address');
          const toInput = document.getElementById('to_address');
          const distanceField = document.getElementById('distance');
      
          if (!fromInput || !toInput || !distanceField) {
            return;
          }
      
          const fromAutocomplete = new google.maps.places.Autocomplete(fromInput);
          const toAutocomplete = new google.maps.places.Autocomplete(toInput);
          const service = new google.maps.DistanceMatrixService();
      
          function calculateDistance() {
            if (fromInput.value.trim() && toInput.value.trim()) {
              service.getDistanceMatrix({
                origins: [fromInput.value.trim()],
                destinations: [toInput.value.trim()],
                travelMode: 'DRIVING',
                unitSystem: google.maps.UnitSystem.METRIC,
              }, function (response, status) {
                if (
                  status === 'OK' &&
                  response.rows &&
                  response.rows[0] &&
                  response.rows[0].elements &&
                  response.rows[0].elements[0] &&
                  response.rows[0].elements[0].status === 'OK'
                ) {
                  const distanceText = response.rows[0].elements[0].distance.text;
                  distanceField.value = distanceText;
                } else {
                  console.warn('DistanceMatrix result not OK', status, response);
                }
              });
            }
          }
      
          fromAutocomplete.addListener('place_changed', calculateDistance);
          toAutocomplete.addListener('place_changed', calculateDistance);
      
          fromInput.addEventListener('blur', () => calculateDistance());
          toInput.addEventListener('blur', () => calculateDistance());
        });
      }     

      // Load the Google Maps script dynamically (once).
      if (typeof google === 'undefined' || !google.maps) {
        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=places`;
        script.async = true;
        script.defer = true;
        script.onload = initDistanceCalculator;
        document.head.appendChild(script);
      } else {
        initDistanceCalculator();
      }
    }
  };
})(jQuery, Drupal, drupalSettings);