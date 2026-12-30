package hostelsocket;
import java.io.*;
import java.net.*;
import java.util.Scanner;

// Manual client for class demonstrations.
public class Client {
    public static void main(String[] args) throws Exception {
        String host = System.getenv("SOCKET_HOST");
        if (host == null || host.isEmpty()) host = "127.0.0.1";
        int port = 5000;
        String portEnv = System.getenv("SOCKET_PORT");
        if (portEnv != null && !portEnv.isEmpty()) port = Integer.parseInt(portEnv);
        try (Socket socket = new Socket(host, port);
             BufferedReader in = new BufferedReader(new InputStreamReader(socket.getInputStream()));
             BufferedWriter out = new BufferedWriter(new OutputStreamWriter(socket.getOutputStream()));
             Scanner sc = new Scanner(System.in)) {
            while (true) {
                System.out.print("choice:payload> ");
                if (!sc.hasNextLine()) break;
                String line = sc.nextLine();
                out.write(line + "\n"); out.flush();
                System.out.println(in.readLine());
                if (line.startsWith("4:")) break;
            }
        }
    }
}
