{{-- Three independent Gmail-style marketing rows; $sections is array of 3 items with: layout, colors, label, sublabel, label_right, headline, body, cta_text, cta_url, image_url --}}
@php
  $gSpacer = 'https://www.gstatic.com/gumdrop/files/spacer-11.gif';
@endphp
<style>
  @media only screen and (max-width: 640px) {
    .ec-gsec-wrap > tbody > tr > td.ec-gsec-stack { display: block !important; width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; }
    .ec-gsec-wrap .ec-gsec-rounded-left { border-radius: 16px 16px 0 0 !important; }
    .ec-gsec-wrap .ec-gsec-rounded-right { border-radius: 0 0 16px 16px !important; }
  }
</style>
<table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" width="100%" style="max-width:860px;margin:0 auto;">
  <tbody>
  @foreach($sections as $idx => $sec)
    @php
      $layout = ($sec['layout'] ?? 'text_left') === 'image_left' ? 'image_left' : 'text_left';
      $textBg = $sec['text_bg'] ?? '#E1F2E4';
      $mediaBg = $sec['media_bg'] ?? '#EEF7F1';
      $ctaBg = $sec['cta_bg'] ?? '#188038';
      $imgUrl = !empty($sec['image_url']) ? $sec['image_url'] : $gSpacer;
      $ctaUrl = !empty($sec['cta_url']) ? $sec['cta_url'] : 'https://sportsdata.com/lobby';
    @endphp
    <tr>
      <td align="center" valign="top" style="padding:0 0 20px;">
        <table role="presentation" cellpadding="0" cellspacing="0" width="100%" class="ec-gsec-wrap" data-ec-gsec="{{ (int) $idx }}" style="border-collapse:separate;border-spacing:0;">
          <tbody>
          <tr>
            @if($layout === 'text_left')
              {{-- Text | Image --}}
              <td class="ec-gsec-stack ec-gsec-rounded-left" width="40%" align="center" valign="top" bgcolor="{{ $textBg }}" style="border-radius:16px 0 0 16px;background-color:{{ $textBg }};">
                @include('emails.google-style._section-text', [
                  'gSpacer' => $gSpacer,
                  'sec' => $sec,
                  'ctaBg' => $ctaBg,
                  'ctaUrl' => $ctaUrl,
                  'sectionIndex' => (int) $idx,
                ])
              </td>
              <td class="ec-gsec-stack ec-gsec-rounded-right" width="60%" align="center" valign="middle" bgcolor="{{ $mediaBg }}" style="vertical-align:middle;border-radius:0 16px 16px 0;background-color:{{ $mediaBg }};">
                @include('emails.google-style._section-media', [
                  'gSpacer' => $gSpacer,
                  'imgUrl' => $imgUrl,
                  'ctaUrl' => $ctaUrl,
                  'sec' => $sec,
                  'sectionIndex' => (int) $idx,
                ])
              </td>
            @else
              {{-- Image | Text --}}
              <td class="ec-gsec-stack ec-gsec-rounded-left" width="60%" align="center" valign="middle" bgcolor="{{ $mediaBg }}" style="vertical-align:middle;border-radius:16px 0 0 16px;background-color:{{ $mediaBg }};">
                @include('emails.google-style._section-media', [
                  'gSpacer' => $gSpacer,
                  'imgUrl' => $imgUrl,
                  'ctaUrl' => $ctaUrl,
                  'sec' => $sec,
                  'sectionIndex' => (int) $idx,
                ])
              </td>
              <td class="ec-gsec-stack ec-gsec-rounded-right" width="40%" align="center" valign="top" bgcolor="{{ $textBg }}" style="border-radius:0 16px 16px 0;background-color:{{ $textBg }};">
                @include('emails.google-style._section-text', [
                  'gSpacer' => $gSpacer,
                  'sec' => $sec,
                  'ctaBg' => $ctaBg,
                  'ctaUrl' => $ctaUrl,
                  'sectionIndex' => (int) $idx,
                ])
              </td>
            @endif
          </tr>
          </tbody>
        </table>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
