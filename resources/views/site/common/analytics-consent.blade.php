<form method="post" action="{{ url('/analytics/consent') }}" style="padding:12px;background:#f3f4f6;color:#172554;text-align:center">@csrf
<span>Allow optional anonymous website analytics? </span>
<button name="consent" value="yes" type="submit">Allow</button> <button name="consent" value="no" type="submit">Decline</button>
</form>