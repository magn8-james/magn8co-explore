
  var fieldsSeparate = [
          { element: "txtAddressSearchSeparateField", field: "Line1", mode: pca.fieldMode.SEARCH },
          { element: "txtLine1SeparateField", field: "Line1", mode: pca.fieldMode.POPULATE },
          { element: "txtTownSeparateField", field: "City", mode: pca.fieldMode.POPULATE },
          { element: "txtCountySeparateField", field: "Province", mode: pca.fieldMode.POPULATE },
          { element: "txtPostcodeSeparateField", field: "PostalCode", mode: pca.fieldMode.POPULATE }
      ],
      options = {
          key: "RR89-DG54-EN85-YZ44"
      },
      controlSeparateField = new pca.Address(fieldsSeparate, options),
      tooltipSeparateField = new pca.Tooltip(document.getElementById('txtAddressSearchSeparateField'), 'Start typing a postcode, street or address');
  controlSeparateField.listen("populate", function (address) {
      document.getElementById("txtAddressSearchSeparateField").value = "";
      $('#finder-error').slideUp('fast');
      document.getElementById('finder-error').style.display = 'none';
      dataLayer.push({'event': 'GAEvent', 'eventCategory': 'Demo', 'eventAction': 'Complete', 'eventLabel': 'Product - Address separate'});
  });
  controlSeparateField.listen("error", showErrorSeparateField);
  function hideHintSeparateField() {
      $('#finderSeparateField').removeClass('bold-border');
      document.getElementById('lblLookupSeparateField').style.display = 'none';
  }
  function showHintSeparateField() {
      if (document.getElementById('txtAddressSearchSeparateField').value === '')
          document.getElementById('lblLookupSeparateField').style.display = 'block';
  }
  function showErrorSeparateField(error) {
      var message = "";
      if (~error.indexOf("Postcode Required")) { message = "Please enter a valid UK postcode"; }
      else if (~error.indexOf("Postcode Invalid")) { message = "Please ensure you enter a valid UK postcode"; }
      else if (~error.indexOf("empty")) { message = "Sorry, we couldn't find any results, please try again"; }
      else {
          message = 'Sorry, you have used today\'s free look-ups.<br />If you have a website and would like to use this functionality please <a href="/contact-us/">get in touch</a> to find out how.';
          $(".search").attr('disabled', 'true');
          $(".recentFavourites").css('visibility', 'hidden');
      }
      document.getElementById('txtAddressSearchSeparateField').disabled = true;
      controlSeparateField.hide();
      tooltipSeparateField.hide();
      showDemoError(message);
      //document.getElementById('finder-error').innerHTML = '<div class="span12"><div class="error"><span>'+message+'</span></div></div>';
      //$('#finder-error').slideDown('fast').css('display', 'block');
      //$('html, body').animate({
      //    scrollTop: $("#finder-error").offset().top
      //}, 400);
      document.getElementById('txtAddressSearchSeparateField').blur();
  }
  $('#txtAddressSearchSeparateField').keydown(function (e) {
      if (e.keyCode == 13) {
          return false;
      }
  });
