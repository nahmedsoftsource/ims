Set WinScriptHost = CreateObject("WScript.Shell")
WinScriptHost.Run Chr(34) & "C:\inetpub\wwwroot\ims\dnrd_scheduler\script.bat" & Chr(34), 0
Set WinScriptHost = Nothing