import { useEffect, useState } from "react";
import { useNavigate } from "@tanstack/react-router";
import { useForm } from "react-hook-form";
import { useToast } from "@/components/ui/use-toast";

const DEFAULT_USERS = [
  {
    email: "admin@arenahub.id",
    password: "password",
    role: "SUPER_ADMIN",
  },
  {
    email: "user@arenahub.id",
    password: "password",
    role: "MULTI_ROLE",
  },
  {
    email: "user2@arenahub.id",
    password: "password",
    role: "MULTI_ROLE",
  },
  {
    email: "budi.santoso@email.com",
    password: "password",
    role: "MULTI_ROLE",
  },
];

export function LoginPage() {
  const [users, setUsers] = useState([]);
  const [error, setError] = useState("");
  const navigate = useNavigate();
  const { toast } = useToast();

  useEffect(() => {
    const existing = localStorage.getItem("users");
    if (!existing) {
      localStorage.setItem("users", JSON.stringify(DEFAULT_USERS));
      setUsers(DEFAULT_USERS);
    } else {
      setUsers(JSON.parse(existing));
    }
  }, []);

  const {
    register,
    handleSubmit,
  } = useForm({
    mode: "onBlur",
  });

  const onSubmit = async (data) => {
    const { email, password: pwd } = data;
    const trimmedEmail = email.trim().toLowerCase();
    const trimmedPwd = pwd.trim();

    const userFound = users.find(
      (u) => u.email.trim().toLowerCase() === trimmedEmail && u.password === trimmedPwd
    );

    if (userFound) {
      localStorage.setItem("user", JSON.stringify(userFound));
      localStorage.setItem("role", userFound.role);

      if (userFound.role === "SUPER_ADMIN") {
        navigate("/dashboard/admin");
      } else {
        navigate("/dashboard");
      }
      setError("");
    } else {
      console.error("Login failed:", { emailInput: trimmedEmail, foundUser: !!userFound });
      setError("Email atau password salah.");
      toast({
        title: "Login gagal",
        description: "Email atau password salah.",
        variant: "destructive",
      });
    }
  };

  return (
    <div className="min-h-screen bg-arena-cream p-8">
      <h2 className="text-3xl font-bold text-arena-dark mb-6">Masuk ke Arena Hub</h2>

      {error && (
        <div className="bg-arena-red text-arena-white p-4 rounded mb-6 animate-shake">
          {error}
        </div>
      )}

      <form onSubmit={handleSubmit(onSubmit)} className="max-w-md space-y-4">
        <div>
          <label className="block text-sm font-medium text-arena-dark mb-2">Email</label>
          <input
            {...register("email", { required: "Email wajib diisi." })}
            type="email"
            placeholder="masukkan email"
            className="w-full border border-arena-gray rounded-md px-4 py-3 focus:outline-none focus:border-arena-primary"
          />
        </div>

        <div>
          <label className="block text-sm font-medium text-arena-dark mb-2">Password</label>
          <input
            {...register("password", { required: "Password wajib diisi." })}
            type="password"
            placeholder="masukkan password"
            className="w-full border border-arena-gray rounded-md px-4 py-3 focus:outline-none focus:border-arena-primary"
          />
        </div>

        <button
          type="submit"
          className="w-full bg-arena-primary text-arena-white font-medium py-3 rounded-md hover:bg-arena-primary-dark transition-colors"
        >
          Masuk
        </button>
      </form>

      <div className="mt-8 text-sm text-arena-gray">
        <p>Atau masuk dengan akun demo:</p>
        <div className="flex gap-3 mt-2">
          <button
            onClick = () => {
              localStorage.setItem("user", JSON.stringify(DEFAULT_USERS[0]));
              localStorage.setItem("role", DEFAULT_USERS[0].role);
              if (DEFAULT_USERS[0].role === "SUPER_ADMIN") {
                navigate("/dashboard/admin");
              } else {
                navigate("/dashboard");
              }
            }
            className="bg-arena-green text-white px-4 py-2 rounded hover:bg-arena-green-dark transition-colors text-sm"
          >
            Super Admin
          </button>
          <button
            onClick = () => {
              localStorage.setItem("user", JSON.stringify(DEFAULT_USERS[1]));
              localStorage.setItem("role", DEFAULT_USERS[1].role);
              if (DEFAULT_USERS[1].role === "SUPER_ADMIN") {
                navigate("/dashboard/admin");
              } else {
                navigate("/dashboard");
              }
            }
            className="bg-arena-green text-white px-4 py-2 rounded hover:bg-arena-green-dark transition-colors text-sm"
          >
            User Biasa
          </button>
          <button
            onClick = () => {
              localStorage.setItem("user", JSON.stringify(DEFAULT_USERS[2]));
              localStorage.setItem("role", DEFAULT_USERS[2].role);
              if (DEFAULT_USERS[2].role === "SUPER_ADMIN") {
                navigate("/dashboard/admin");
              } else {
                navigate("/dashboard");
              }
            }
            className="bg-arena-green text-white px-4 py-2 rounded hover:bg-arena-green-dark transition-colors text-sm"
          >
            User Multi-Role
          </button>
        </div>
      </div>
    </div>
  );
}