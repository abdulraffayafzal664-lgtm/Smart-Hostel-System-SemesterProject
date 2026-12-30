@echo off
setlocal
set "JDK=%JAVA_HOME%"
if not defined JDK set "JDK=C:\Program Files\Apache NetBeans\jdk"
if not exist "%JDK%\bin\javac.exe" (
  echo Java JDK not found. Set JAVA_HOME.
  exit /b 1
)
if not exist java\classes mkdir java\classes
"%JDK%\bin\javac.exe" -d java\classes java\src\hostelsocket\*.java
if errorlevel 1 exit /b 1
"%JDK%\bin\java.exe" -cp java\classes hostelsocket.Server
