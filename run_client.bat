@echo off
setlocal
set "JDK=%JAVA_HOME%"
if not defined JDK set "JDK=C:\Program Files\Apache NetBeans\jdk"
"%JDK%\bin\javac.exe" -d java\classes java\src\hostelsocket\*.java
if errorlevel 1 exit /b 1
"%JDK%\bin\java.exe" -cp java\classes hostelsocket.Client
