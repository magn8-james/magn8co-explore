
  var fieldsSeparate = [
          { element: "txtAddressSearchSeparateField_4", field: "Line1", mode: pca.fieldMode.SEARCH },
          { element: "txtLine1SeparateField_4", field: "Line1", mode: pca.fieldMode.POPULATE },
          { element: "txtTownSeparateField_4", field: "City", mode: pca.fieldMode.POPULATE },
          { element: "txtCountySeparateField_4", field: "Province", mode: pca.fieldMode.POPULATE },
          { element: "txtPostcodeSeparateField_4", field: "PostalCode", mode: pca.fieldMode.POPULATE }
      ],
      options = {
          key: "RR89-DG54-EN85-YZ44"
      },
      controlSeparateField = new pca.Address(fieldsSeparate, options),
      tooltipSeparateField = new pca.Tooltip(document.getElementById('txtAddressSearchSeparateField_4'), 'Start typing a postcode, street or address');
  controlSeparateField.listen("populate", function (address) {
      document.getElementById("txtAddressSearchSeparateField_4").value = "";
      $('#finder-error').slideUp('fast');
      document.getElementById('finder-error').style.display = 'none';
      dataLayer.push({'event': 'GAEvent', 'eventCategory': 'Demo', 'eventAction': 'Complete', 'eventLabel': 'Product - Address separate'});
  });
  controlSeparateField.listen("error", showErrorSeparateField);
  function hideHintSeparateField() {
      $('#finderSeparateField_4').removeClass('bold-border');
      document.getElementById('lblLookupSeparateField_4').style.display = 'none';
  }
  function showHintSeparateField() {
      if (document.getElementById('txtAddressSearchSeparateField_4').value === '')
          document.getElementById('lblLookupSeparateField_4').style.display = 'block';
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
      document.getElementById('txtAddressSearchSeparateField_4').disabled = true;
      controlSeparateField.hide();
      tooltipSeparateField.hide();
      showDemoError(message);
      //document.getElementById('finder-error').innerHTML = '<div class="span12"><div class="error"><span>'+message+'</span></div></div>';
      //$('#finder-error').slideDown('fast').css('display', 'block');
      //$('html, body').animate({
      //    scrollTop: $("#finder-error").offset().top
      //}, 400);
      document.getElementById('txtAddressSearchSeparateField_4').blur();
  }
  $('#txtAddressSearchSeparateField_4').keydown(function (e) {
      if (e.keyCode == 13) {
          return false;
      }
  });
